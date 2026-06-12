@extends('errors.layout')

@section('title', __('خطأ داخلي في الخادم'))
@section('code', '500')
@section('badge', __('حدث خطأ غير متوقع'))
@section('message')
{{ __('حدث خلل مؤقت في الخادم. فريقنا على علم بذلك، جرّب تحديث الصفحة أو عُد إلى الصفحة الرئيسية.') }}
@endsection
@section('showContact', '1')


