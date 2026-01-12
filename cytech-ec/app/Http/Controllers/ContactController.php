<?php

namespace App\Http\Controllers;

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
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string'],
        ], [
            'name.required' => '名前を入力してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => '正しいメールアドレスを入力してください',
            'message.required' => 'お問い合わせ内容を入力してください',
        ]);

        // メール送信（開発環境ではログに出力）
        Mail::raw(
            "お問い合わせがありました。\n\n" .
                "名前: {$request->name}\n" .
                "メールアドレス: {$request->email}\n" .
                "お問い合わせ内容:\n{$request->message}",
            function ($message) use ($request) {
                $message->to('admin@example.com') // 管理者のメールアドレス
                    ->subject('お問い合わせ')
                    ->from($request->email, $request->name);
            }
        );

        return redirect('/')->with('success', 'お問い合わせを送信しました');
    }
}
