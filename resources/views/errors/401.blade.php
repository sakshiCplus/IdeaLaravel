@props([
    'code'=> 401,
    'msg' => __('Unauthorized'),
    'title' =>" 401  | " .__('Unauthorized'),
])
@extends('errors::minimal')
