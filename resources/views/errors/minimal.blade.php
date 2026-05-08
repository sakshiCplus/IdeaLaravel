<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])


  <style>
    body {
      font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
    }
  </style>
</head>
<body class="antialiased bg-white text-black dark:bg-gray-800 dark:text-white">
<div class="relative flex items-top justify-center min-h-screen sm:items-center sm:pt-0" role="main">
  <div class="max-w-xl mx-auto sm:px-6 lg:px-8 uppercase!">
    <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
      <h1 class="px-4 text-lg text-black border-r border-gray-400 dark:text-white font-bold">
        @yield('code')
      </h1>

      <div class="ml-4 text-lg text-black dark:text-white font-bold  ">
        @yield('message')
      </div>
    </div>
  </div>
</div>
</body>
</html>
