<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NewsCategoryController extends Controller
{
    public function index() { return view('admin.news_category.index'); }
    public function create() { return view('admin.news_category.create'); }
    public function store(Request $request) { /* proses simpan */ }
    public function show($id) { /* tampil detail */ }
    public function edit($id) { return view('admin.news_category.edit'); }
    public function update(Request $request, $id) { /* proses update */ }
    public function destroy($id) { /* proses hapus */ }
}