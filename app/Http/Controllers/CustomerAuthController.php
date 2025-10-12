<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;

class CustomerAuthController extends Controller
{
    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        return view('customers.register');
    }

    /**
     * Handle customer registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        // Create customer
        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'is_verified' => false,
        ]);

        // Generate and send OTP
        $otp = $customer->generateOtp();
        $this->sendOtpEmail($customer, $otp);

        // Store customer ID in session for OTP verification
        Session::put('customer_registration_id', $customer->id);

        return redirect()->route('customer.verify-otp')
            ->with('success', 'Registration successful! Please check your email for the OTP to verify your account.');
    }

    /**
     * Show OTP verification form
     */
    public function showOtpForm()
    {
        if (!Session::has('customer_registration_id') && !Session::has('customer_forgot_password_id')) {
            return redirect()->route('customer.login')
                ->with('error', 'Session expired. Please try again.');
        }

        return view('customers.verify-otp');
    }

    /**
     * Verify OTP and activate account
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $customerId = Session::get('customer_registration_id') ?? Session::get('customer_forgot_password_id');

        if (!$customerId) {
            return back()->with('error', 'Session expired. Please try again.');
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return back()->with('error', 'Customer not found.');
        }

        if (!$customer->isOtpValid($request->otp)) {
            return back()->with('error', 'Invalid or expired OTP. Please try again.');
        }

        // For registration verification
        if (Session::has('customer_registration_id')) {
            $customer->markAsVerified();
            Auth::guard('customer')->login($customer);
            Session::forget('customer_registration_id');

            return redirect()->route('index')
                ->with('success', 'Account verified successfully! Welcome to Jaipur Jazba.');
        }

        // For forgot password verification
        if (Session::has('customer_forgot_password_id')) {
            $customer->clearOtp();
            Session::put('customer_reset_password_id', $customer->id);
            Session::forget('customer_forgot_password_id');

            return redirect()->route('customer.reset-password')
                ->with('success', 'OTP verified! Please set your new password.');
        }

        return back()->with('error', 'Something went wrong.');
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('customers.login');
    }

    /**
     * Handle customer login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (!$customer) {
            return back()->with('error', 'Invalid credentials.');
        }

        if (!$customer->is_verified) {
            // Regenerate OTP and redirect to verification
            $otp = $customer->generateOtp();
            $this->sendOtpEmail($customer, $otp);
            Session::put('customer_registration_id', $customer->id);

            return redirect()->route('customer.verify-otp')
                ->with('info', 'Your account is not verified. Please check your email for the OTP.');
        }

        if (!Hash::check($request->password, $customer->password)) {
            return back()->with('error', 'Invalid credentials.');
        }

        Auth::guard('customer')->login($customer, $request->filled('remember'));

        return redirect()->intended(route('index'))
            ->with('success', 'Welcome back, ' . $customer->name . '!');
    }

    /**
     * Logout customer
     */
    public function logout()
    {
        Auth::guard('customer')->logout();
        Session::flush();

        return redirect()->route('index')
            ->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('customers.forgot-password');
    }

    /**
     * Send OTP for password reset
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:customers,email',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (!$customer->is_verified) {
            return back()->with('error', 'Account not verified. Please complete registration first.');
        }

        $otp = $customer->generateOtp();
        $this->sendOtpEmail($customer, $otp, 'reset');

        Session::put('customer_forgot_password_id', $customer->id);

        return redirect()->route('customer.verify-otp')
            ->with('success', 'OTP sent to your email. Please verify to reset your password.');
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm()
    {
        if (!Session::has('customer_reset_password_id')) {
            return redirect()->route('customer.forgot-password')
                ->with('error', 'Session expired. Please try again.');
        }

        return view('customers.reset-password');
    }

    /**
     * Reset customer password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $customerId = Session::get('customer_reset_password_id');

        if (!$customerId) {
            return back()->with('error', 'Session expired. Please try again.');
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return back()->with('error', 'Customer not found.');
        }

        $customer->update([
            'password' => $request->password,
        ]);

        Session::forget('customer_reset_password_id');

        return redirect()->route('customer.login')
            ->with('success', 'Password reset successfully! Please login with your new password.');
    }

    /**
     * Send OTP email
     */
    private function sendOtpEmail(Customer $customer, string $otp, string $type = 'registration')
    {
        $subject = $type === 'registration'
            ? 'Verify Your Jaipur Jazba Account'
            : 'Reset Your Password - Jaipur Jazba';

        $message = $type === 'registration'
            ? "Welcome to Jaipur Jazba! Your verification OTP is: {$otp}. This OTP will expire in 10 minutes."
            : "Your password reset OTP is: {$otp}. This OTP will expire in 10 minutes.";


            Mail::raw($message, function ($mail) use ($customer, $subject) {
                $mail->to($customer->email, $customer->name)
                     ->subject($subject);
            });

    }

    /**
     * Resend OTP
     */
    public function resendOtp()
    {
        $customerId = Session::get('customer_registration_id') ?? Session::get('customer_forgot_password_id');

        if (!$customerId) {
            return back()->with('error', 'Session expired. Please try again.');
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return back()->with('error', 'Customer not found.');
        }

        $type = Session::has('customer_registration_id') ? 'registration' : 'reset';
        $otp = $customer->generateOtp();
        $this->sendOtpEmail($customer, $otp, $type);

        return back()->with('success', 'OTP resent successfully! Please check your email.');
    }
}
