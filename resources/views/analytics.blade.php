@extends('layouts.app')

@section('title', 'Analytics - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-chart-bar"></i> Analytics & Insights</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Post Statistics -->
    @if(isset($postStats))
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h3 class="text-primary"><i class="fas fa-file-alt"></i> {{ $postStats['total_posts'] ?? 0 }}</h3>
                    <p class="mb-0 text-muted">Total Posts</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-info">
                <div class="card-body">
                    <h3 class="text-info"><i class="fas fa-clock"></i> {{ $postStats['scheduled_posts'] ?? 0 }}</h3>
                    <p class="mb-0 text-muted">Scheduled</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h3 class="text-success"><i class="fas fa-check-circle"></i> {{ $postStats['posted_posts'] ?? 0 }}</h3>
                    <p class="mb-0 text-muted">Posted</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h3 class="text-warning"><i class="fas fa-edit"></i> {{ $postStats['draft_posts'] ?? 0 }}</h3>
                    <p class="mb-0 text-muted">Draft</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Content Insights -->
    @if(isset($contentInsights))
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5><i class="fas fa-lightbulb"></i> Content Type Insights (AI Analysis)</h5>
        </div>
        <div class="card-body">
            @if(isset($contentInsights['most_effective_type']))
                <div class="alert alert-info">
                    <i class="fas fa-star me-2"></i>
                    <strong>Most Effective Content Type:</strong> 
                    <span class="badge bg-primary fs-6">{{ $contentInsights['most_effective_type'] }}</span>
                </div>
            @endif
            
            @if(isset($contentInsights['content_analysis']) && !empty($contentInsights['content_analysis']))
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Content Type</th>
                                <th>Avg Engagement Rate</th>
                                <th>Avg Reach</th>
                                <th>Total Likes</th>
                                <th>Post Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contentInsights['content_analysis'] as $type => $data)
                                <tr>
                                    <td><strong>{{ $type }}</strong></td>
                                    <td>
                                        <span class="badge bg-info">{{ $data['avg_engagement_rate'] ?? 0 }}%</span>
                                    </td>
                                    <td>{{ number_format($data['avg_reach'] ?? 0) }}</td>
                                    <td>{{ number_format($data['total_likes'] ?? 0) }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $data['post_count'] ?? 0 }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Belum ada data analisis konten. Mulai posting konten untuk mendapatkan insights!
                </div>
            @endif
            
            @if(isset($contentInsights['recommendations']))
                <div class="mt-3 p-3 bg-light rounded">
                    <h6><i class="fas fa-lightbulb me-2 text-warning"></i>Recommendations:</h6>
                    <p class="mb-0">{{ $contentInsights['recommendations']['insight'] ?? 'No recommendations available' }}</p>
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Engagement Analysis -->
    @if(isset($engagementAnalysis))
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5><i class="fas fa-users"></i> Audience Engagement Analysis (AI)</h5>
        </div>
        <div class="card-body">
            @if(isset($engagementAnalysis['optimal_posting_hours']) && !empty($engagementAnalysis['optimal_posting_hours']))
                <div class="mb-4">
                    <h6><i class="fas fa-clock me-2"></i>Optimal Posting Hours:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($engagementAnalysis['optimal_posting_hours'] as $hour)
                            <span class="badge bg-primary fs-6 px-3 py-2">
                                <i class="fas fa-clock me-1"></i>{{ $hour }}:00
                            </span>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Default Optimal Hours:</strong> 09:00, 14:00, 18:00, 20:00
                    <br><small>Posting pada jam-jam ini biasanya mendapatkan engagement yang lebih baik.</small>
                </div>
            @endif
            
            @if(isset($engagementAnalysis['predicted_interactions']))
                <div class="mb-3">
                    <h6><i class="fas fa-chart-line me-2"></i>Predicted Interactions:</h6>
                    <p class="fs-4 text-primary mb-0">
                        <strong>{{ number_format($engagementAnalysis['predicted_interactions']) }}</strong>
                    </p>
                </div>
            @endif
            
            @if(isset($engagementAnalysis['trending_topics']) && !empty($engagementAnalysis['trending_topics']))
                <div class="mb-3">
                    <h6><i class="fas fa-fire me-2"></i>Trending Topics:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($engagementAnalysis['trending_topics'] as $topic)
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="fas fa-hashtag me-1"></i>{{ $topic }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
            
            @if(isset($engagementAnalysis['insights']))
                <div class="alert alert-info mt-3">
                    <i class="fas fa-brain me-2"></i>
                    <strong>AI Insights:</strong> {{ $engagementAnalysis['insights'] }}
                </div>
            @endif
        </div>
    </div>
    @else
        <div class="card mb-4">
            <div class="card-body text-center py-5">
                <i class="fas fa-chart-line fa-3x text-muted mb-3 d-block"></i>
                <p class="text-muted mb-2">Belum ada data engagement yang tersedia.</p>
                <p class="text-muted">Mulai posting konten untuk mendapatkan insights!</p>
            </div>
        </div>
    @endif

    <!-- Recent Posts Performance -->
    @if(isset($allPosts) && $allPosts->count() > 0)
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5><i class="fas fa-list"></i> Recent Posts</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Platform</th>
                            <th>Content Type</th>
                            <th>Scheduled Time</th>
                            <th>Status</th>
                            <th>Performance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allPosts->take(10) as $post)
                            <tr>
                                <td><strong>{{ $post->title }}</strong></td>
                                <td>{{ $post->platform->name ?? 'N/A' }}</td>
                                <td>{{ $post->contentType->type_name ?? 'N/A' }}</td>
                                <td>
                                    <small>{{ $post->scheduled_time->format('d M Y H:i') }}</small>
                                </td>
                                <td>
                                    @if($post->status == 'posted')
                                        <span class="badge bg-success">Posted</span>
                                    @elseif($post->status == 'scheduled')
                                        <span class="badge bg-info">Scheduled</span>
                                    @elseif($post->status == 'draft')
                                        <span class="badge bg-warning">Draft</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($post->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($post->actual_performance)
                                        <small>
                                            <i class="fas fa-heart text-danger"></i> {{ $post->actual_performance['likes'] ?? 0 }}
                                            <i class="fas fa-comment text-primary ms-2"></i> {{ $post->actual_performance['comments'] ?? 0 }}
                                        </small>
                                    @elseif($post->predicted_performance)
                                        <small class="text-muted">
                                            <i class="fas fa-eye"></i> Predicted: {{ $post->predicted_performance['likes'] ?? 0 }} likes
                                        </small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
