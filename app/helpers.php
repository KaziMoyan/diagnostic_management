<?php

use RealRashid\SweetAlert\Facades\Alert;

function phoneNoRegex()
{
    return "/^(?=.{11}$)(01[3-9])\d+$/"; // [3-9] for BD phone no
}

function redirectRouteHelper($route = null,$message=null)
{
    if ($route == null) {
        Alert::toast($message==null ? 'Something went wrong Try again !' : $message, 'error')->timerProgressBar();
        return back();
    } else {
        Alert::toast($message==null ? 'Successfully Created !' : $message, 'success')->timerProgressBar();
        return redirect()->route($route);
    }
}

function redirectUpdateRoute($route = null,$message = null)
{
    if ($route == null) {
        Alert::toast($message==null ? 'Something went wrong Try again !' : $message, 'error')->timerProgressBar();
        return back();
    } else {
        Alert::toast($message==null ? 'Successfully Updated !' : $message, 'success')->timerProgressBar();
        return redirect()->route($route);
    }
}

function redirectRouteHelperWithParams($route = null, $params = null ,$message=null)
{
    if ($route == null) {
        Alert::toast($message==null ? 'Something went wrong Try again !' : $message, 'error')->timerProgressBar();
        return back();
    } else {
        Alert::toast($message==null ? 'Successfully Stored' : $message, 'success')->timerProgressBar();
        return redirect()->route($route, $params);
    }
}

function imageUpload($file, $file_path = null)
{
    $file_name = $file_path . '/' . time() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('images/' . $file_path . '/'), $file_name);
    return $file_name;
}

function removeOldImage($file)
{
    unset($file);
}
function mySubdomain()
{
    return session('subdomain');
}
