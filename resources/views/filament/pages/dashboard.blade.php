<x-filament-panels::page>
    <style>
        :root {
            --primary-color: #6C5CE7;
            --secondary-color: #F2F2F2;
            --text-color: #333;
            --light-text-color: #666;
            --background-color: #fff;
            --border-color: #ddd;
        }

        .custom-dashboard-container {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .button {
            background-color: var(--primary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #5a4ab9;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: var(--background-color);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px_12px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .stat-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--light-text-color);
        }

        .stat-card p {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .chat-container {
            background-color: var(--background-color);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            padding: 1.5rem;
        }

        .chat-messages {
            height: 300px;
            overflow-y: auto;
            margin-bottom: 1rem;
            padding-right: 1rem;
        }

        .message {
            margin-bottom: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            max-width: 80%;
        }

        .user-message {
            background-color: var(--primary-color);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }

        .ai-message {
            background-color: var(--secondary-color);
            color: var(--text-color);
            border-bottom-left-radius: 0;
        }

        .chat-input {
            display: flex;
        }

        .chat-input input {
            flex-grow: 1;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-right: 0.5rem;
        }
    </style>

    <div class="custom-dashboard-container">
        <div class="header">
            <h1>Custom Dashboard</h1>
            <button class="button">New Report</button>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Users</h3>
                <p>1,234</p>
            </div>
            <div class="stat-card">
                <h3>Revenue</h3>
                <p>$56,789</p>
            </div>
            <div class="stat-card">
                <h3>Tasks</h3>
                <p>42</p>
            </div>
        </div>

        <div class="chat-container">
            <h2>AI Assistant</h2>
            <div class="chat-messages">
                <div class="message ai-message">
                    Hello! How can I help you today?
                </div>
                <div class="message user-message">
                    What are the latest user signups?
                </div>
                 <div class="message ai-message">
                    There have been 15 new signups in the last 24 hours.
                </div>
            </div>
            <div class="chat-input">
                <input type="text" placeholder="Type your message...">
                <button class="button">Send</button>
            </div>
        </div>
    </div>
</x-filament-panels::page>
