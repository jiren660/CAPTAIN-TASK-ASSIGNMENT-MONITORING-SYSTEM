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
            background-color: #e0e7ff;
            color: #4338ca;
        }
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
        .detail-row {
            margin-bottom: 8px;
            font-size: 15px;
        }
        .detail-label {
            font-weight: 700;
            color: #475569;
        }
        .detail-value {
            color: #64748b;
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
            background-color: #fef9c3;
            color: #854d0e;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <div class="icon-container">
                    <svg class="icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h1 class="title">New Project Request</h1>
                <p class="subtitle">{{ $creator->first_name }} has requested approval for a new project.</p>
            </div>
            
            <div class="body">
                <p class="greeting">Hello {{ $notifiable->first_name }},</p>
                <p class="message">
                    A new project has been created in your workspace and is pending your review and approval.
                </p>

                <div class="project-card">
                    <span class="badge">Pending Approval</span>
                    <p class="project-label">Project Name</p>
                    <h2 class="project-name">{{ $project->name }}</h2>
                    
                    <div class="detail-row">
                        <span class="detail-label">Requested by:</span>
                        <span class="detail-value">{{ $creator->first_name }} {{ $creator->last_name }}</span>
                    </div>
                    @if($project->space)
                    <div class="detail-row">
                        <span class="detail-label">Space:</span>
                        <span class="detail-value">{{ $project->space->name }}</span>
                    </div>
                    @endif
                    @if($project->description)
                    <div class="detail-row" style="margin-top: 16px;">
                        <span class="detail-label">Description:</span>
                        <p class="detail-value" style="margin-top: 4px; line-height: 1.5;">{!! strip_tags($project->description) !!}</p>
                    </div>
                    @endif
                </div>

                <div class="action">
                    <a href="{{ $url }}" class="btn">Review Project</a>
                </div>
            </div>

            <div class="footer">
                <p class="footer-text">&copy; {{ date('Y') }} Captain TAMS. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
