<?php

use Illuminate\Support\Facades\Session;

if (!function_exists('getSchoolPrimaryColor')) {
    function getSchoolPrimaryColor()
    {
        return Session::get('school_primary_color', '#2563EB');
    }
}

if (!function_exists('getSchoolSecondaryColor')) {
    function getSchoolSecondaryColor()
    {
        return Session::get('school_secondary_color', '#7C3AED');
    }
}

if (!function_exists('getSchoolName')) {
    function getSchoolName()
    {
        return Session::get('school_name', 'ShelbyCampus');
    }
}

if (!function_exists('getSchoolLogo')) {
    function getSchoolLogo()
    {
        return Session::get('school_logo');
    }
}

if (!function_exists('getSchoolAddress')) {
    function getSchoolAddress()
    {
        return Session::get('school_address', '');
    }
}

if (!function_exists('getSchoolPhone')) {
    function getSchoolPhone()
    {
        return Session::get('school_phone', '');
    }
}

if (!function_exists('getSchoolEmail')) {
    function getSchoolEmail()
    {
        return Session::get('school_email', '');
    }
}

if (!function_exists('getSchoolFooterText')) {
    function getSchoolFooterText()
    {
        return Session::get('school_footer_text', '');
    }
}
