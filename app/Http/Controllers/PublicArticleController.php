<?php
namespace App\Http\Controllers; use App\Models\Article;
class PublicArticleController extends Controller { public function index(){ $articles=Article::with(['category','tags','user.profile'])->latest()->paginate(6); return view('public.home',compact('articles')); } public function show($slug){ $article=Article::with(['category','tags','user.profile'])->where('slug',$slug)->firstOrFail(); return view('public.show',compact('article')); }}
