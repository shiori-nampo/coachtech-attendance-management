@extends('layouts.auth')


@section('css')
<link rel="stylesheet" href="{{ asset('css/auth/verify.css') }}"/>
@endsection

@section('content')
<div class="email-content">
  <h1 class="email-content__heading">登録していただいたメールアドレスに認証メールを送付しました。<br>メール認証を完了してください。</h1>
  <a class="email-content__link" href="" target="" rel="">認証はこちらから</a>
  <form class="email-content__form">
    <button class="email-content__btn" type="submit">認証メールを再送する</button>
  </form>
</div>
@endsection