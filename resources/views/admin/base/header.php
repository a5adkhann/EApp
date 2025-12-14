<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apexion Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-r from-slate-900 to-black text-white hidden md:flex flex-col">
        <div class="p-6 text-xl font-bold border-b border-gray-700">
            <img src="../../logo.png" width="50" class="justify-self-center">
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="#" class="block px-4 py-2 rounded bg-gray-800">Dashboard</a>
            <a href="/dashboard/addcategory" class="block px-4 py-2 rounded hover:bg-gray-800">Categories</a>
            <a href="/dashboard/addproduct" class="block px-4 py-2 rounded hover:bg-gray-800">Products</a>
            <a href="" class="block px-4 py-2 rounded hover:bg-gray-800">Settings</a>
            
            <form action="/logout" method="POST" class="group">
                <input type="hidden" name="_token" value="<?php echo csrf_token();?>">
                <button class="block px-4 py-2 rounded group-hover:bg-red-800">Logout</button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Top Navbar -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-semibold">Apexion</h1>
            <div class="flex items-center gap-4">
                <span class="text-gray-600">Admin</span>
                <img src="https://i.pravatar.cc/40" class="rounded-full">
            </div>
        </header>