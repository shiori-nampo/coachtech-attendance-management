<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{

  public function toResponse($request)
  {
    $user = $request->user();

    if ($user->is_admin) {
      return redirect('/admin/attendance/list');
    }

    return auth()->user()->is_admin
    ? redirect()->intended('/admin/attendance/list')
    : redirect()->intended('/attendance');
  }

}