<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\FeedbackRequest;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function index()
    {
        return view('frontend.feedback.index');
    }

    public function store(FeedbackRequest $request)
    {
        try {
            Feedback::create($request->validated());

            return redirect()
                ->route('feedback.index')
                ->with('success', 'Terima kasih! Masukan dan saran Anda telah berhasil dikirim.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan. Silakan coba lagi.')
                ->withInput();
        }
    }
}