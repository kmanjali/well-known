@php
    $blog_categories = DB::table('blog_categories')->get();
    $blogs = DB::table('blogs')->select('blogs.*', 'blog_categories.category')
        ->join('blog_categories', 'blog_categories.id', '=', 'blogs.category_id')
        ->limit(5)->get();
@endphp
<div class="post-sidebar">

    <div class="widget sidebar-categories border-animation-left mb-5">
        <h5 class="widget-title text-uppercase border-bottom pb-3 mb-3">Categories</h5>
        <ul class="list-unstyled">
        <li>
            <a href="{{route('blogs')}}" class="item-anchor">All</a>
        </li>
        @foreach ($blog_categories as $item)
            <li>
                <a href="{{route('blog-category', $item->slug)}}" class="item-anchor">{{$item->category}}</a>
            </li>
        @endforeach
        </ul>
    </div>
    <div class="widget sidebar-recent-post mb-5">
        <h5 class="widget-title text-uppercase border-bottom pb-3 mb-3">Recent Posts</h5>

        @foreach ($blogs as $item)
            <div class="sidebar-post-item d-flex justify-content-center">
                <div class="row">
                    <div class="sidebar-post-content text-uppercase">
                    <div class="post-meta fs-6 text-secondary">
                        <span class="meta-date">{{date('M d, Y', strtotime($item->created_at))}}</span>
                    </div>
                    <h6 class="post-title">
                        <a href="{{route('blog.detail', $item->slug)}}">{{$item->title}}</a>
                    </h6>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>
