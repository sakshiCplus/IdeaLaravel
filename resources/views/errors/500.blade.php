@props([
    'code'=> 500,
    'msg' =>__('Server Error'),
    'title' =>" 500  | " . __('Server Error'),
])
@extends('errors::minimal')
