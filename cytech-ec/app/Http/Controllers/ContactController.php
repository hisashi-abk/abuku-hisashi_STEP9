<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * お問い合わせフォームを表示
     */
    public function create()
    {
        return view('contact.create');
    }

    /**
     * お問い合わせを送信
     */
    public function store(StoreContactRequest $request)
    {
        $validated = $request->validated();

        // メール送信（開発環境ではログに出力）
        Mail::raw(
            "お問い合わせがありました。\n\n" .
                "名前: {$validated['name']}\n" .
                "メールアドレス: {$validated['email']}\n" .
                "お問い合わせ内容:\n{$validated['message']}",
            function ($message) use ($validated) {
                $message->to('admin@example.com') // 管理者のメールアドレス
                    ->subject('お問い合わせ')
                    ->from($validated['email'], $validated['name']);
            }
        );

        return redirect('/')->with('success', 'お問い合わせを送信しました');
    }
}
