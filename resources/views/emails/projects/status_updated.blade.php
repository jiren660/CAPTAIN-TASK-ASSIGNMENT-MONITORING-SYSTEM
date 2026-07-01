<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            -webkit-font-smoothing: antialiased;
            margin: 0;
            padding: 0;
        }
        .wrapper {
            background-color: #f8fafc;
            padding: 40px 20px;
            width: 100%;
            box-sizing: border-box;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .header {
            padding: 40px 40px 30px;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
        }
        .icon-container {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            margin-bottom: 20px;
        }
        .icon-approved { background-color: #dcfce7; color: #166534; }
        .icon-rejected { background-color: #fee2e2; color: #991b1b; }
        .icon-svg { width: 32px; height: 32px; }
        .title {
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 10px;
            color: #0f172a;
        }
        .subtitle {
            font-size: 16px;
            color: #64748b;
            margin: 0;
            line-height: 1.5;
        }
        .body {
            padding: 40px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin: 0 0 24px;
        }
        .message {
            font-size: 16px;
            line-height: 1.625;
            color: #475569;
            margin: 0 0 32px;
        }
        .project-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 32px;
        }
        .project-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 800;
            color: #94a3b8;
            margin: 0 0 8px;
        }
        .project-name {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 16px;
        }
        .rejection-reason {
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
            padding: 16px;
            margin-top: 16px;
            border-radius: 0 8px 8px 0;
        }
        .rejection-label {
            font-size: 12px;
            font-weight: 800;
            color: #991b1b;
            margin: 0 0 4px;
            text-transform: uppercase;
        }
        .rejection-text {
            font-size: 15px;
            color: #7f1d1d;
            margin: 0;
        }
        .action {
            text-align: center;
            margin: 40px 0 20px;
        }
        .btn {
            display: inline-block;
            padding: 14px 32px;
            background-color: #4f46e5;
            color: #ffffff !important;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            border-radius: 9999px;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
        }
        .btn:hover {
            background-color: #4338ca;
        }
        .footer {
            padding: 30px 40px;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }
        .footer-text {
            font-size: 14px;
            color: #94a3b8;
            margin: 0;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .badge-approved { background-color: #dcfce7; color: #166534; }
        .badge-rejected { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                @if($status === 'approved')
                <div class="icon-container icon-approved">
                    <svg class="icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                @else
                <div class="icon-container icon-rejected">
                    <svg class="icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                @endif
                <h1 class="title">Project Request {{ ucfirst($statusVerb) }}</h1>
                <p class="subtitle">{{ $owner->first_name }} has reviewed your project.</p>
            </div>
            
            <div class="body">
                <p class="greeting">Hello {{ $notifiable->first_name }},</p>
                <p class="message">
                    We wanted to let you know that your recent project request has been <strong>{{ $statusVerb }}</strong> by the workspace owner.
                </p>

                <div class="project-card">
                    <span class="badge badge-{{ $status }}">Status: {{ ucfirst($statusVerb) }}</span>
                    <p class="project-label">Project Name</p>
                    <h2 class="project-name">{{ $project->name }}</h2>
                    
                    @if($status === 'rejected' && $project->rejection_reason)
                    <div class="rejection-reason">
                        <p class="rejection-label">Reason for rejection:</p>
                        <p class="rejection-text">{{ $project->rejection_reason }}</p>
                    </div>
                    @endif
                </div>

                <div class="action">
                    <a href="{{ $url }}" class="btn">View Project Details</a>
                </div>
            </div>

            <div class="footer">
                <p class="footer-text">&copy; {{ date('Y') }} Captain TAMS. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
