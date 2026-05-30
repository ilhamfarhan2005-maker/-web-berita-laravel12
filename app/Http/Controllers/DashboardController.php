<?php
namespace App\Http\Controllers; use App\Models\{Article,Category,Tag,User};
class DashboardController extends Controller { public function index(){ return view('admin.dashboard', ['articleCount'=>Article::count(),'categoryCount'=>Category::count(),'tagCount'=>Tag::count(),'userCount'=>User::count(),'latestArticles'=>Article::with(['category','user'])->latest()->take(5)->get()]); }}
