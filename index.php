<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TASKORA | Smart Task Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="app-container">

        <aside class="sidebar">
            <div class="brand">TASK<span>ORA</span></div>
            <p class="sidebar-label">WORKSPACE</p>

            <nav>
    <a href="#" class="nav-link active" data-page="dashboard">▦ Dashboard</a>
    <a href="#" class="nav-link" data-page="mytasks">◷ My Tasks</a>
    <a href="#" class="nav-link" data-page="completed">✓ Completed</a>
</nav>

            <div class="sidebar-bottom">
                <p>Stay focused.</p>
                <span>One task at a time.</span>
            </div>
        </aside>

        <main class="main-content">

            <header class="topbar">
                <div>
                    <p class="eyebrow">PERSONAL WORKSPACE</p>
                    <h1>My Dashboard</h1>
                </div>
                <div class="profile">T</div>
            </header>

            <section class="welcome">
                <div>
                    <p class="eyebrow">YOUR DAY, YOUR PACE</p>
                    <h2>Make today count.</h2>
                    <p>Organize your priorities and get things done.</p>
                </div>
                <div class="welcome-icon">✦</div>
            </section>

            <section class="stats">
                <div class="stat-card">
                    <span>Total Tasks</span>
                    <h2 id="totalCount">0</h2>
                    <small>All your tasks</small>
                </div>

                <div class="stat-card">
                    <span>Pending</span>
                    <h2 id="pendingCount">0</h2>
                    <small>Waiting to be done</small>
                </div>

                <div class="stat-card">
                    <span>Completed</span>
                    <h2 id="completedCount">0</h2>
                    <small>Successfully finished</small>
                </div>
            </section>

            <section class="task-section">

                <div class="section-heading">
                    <div>
                        <p class="eyebrow">YOUR WORKFLOW</p>
                        <h2>My Tasks</h2>
                    </div>
                    <button class="add-btn" onclick="openTaskForm()">+ Add Task</button>
                </div>

                <div class="toolbar">
                    <input type="text" id="searchInput" placeholder="Search your tasks...">
                    <button type="button" id="clearSearch">Clear</button>
                    <select id="filterStatus">
                        <option value="All">All Tasks</option>
                        <option value="Pending">Pending</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>

                <div id="taskList" class="task-list">
                    <div class="empty-state">
                        <div>✦</div>
                        <h3>No tasks yet</h3>
                        <p>Add your first task to get started.</p>
                    </div>
                </div>

            </section>

        </main>

    </div>

    <div id="taskModal" class="modal">
        <div class="modal-content">

            <div class="modal-heading">
                <div>
                    <p class="eyebrow">NEW ACTIVITY</p>
                    <h2>Create a Task</h2>
                </div>
                <button class="close-btn" onclick="closeTaskForm()">×</button>
            </div>

            <form id="taskForm">

                <label>Task Title *</label>
                <input type="text" id="taskTitle" placeholder="What needs to be done?" required>

                <label>Description</label>
                <textarea id="taskDescription" placeholder="Add some details..."></textarea>

                <div class="form-row">
                    <div>
                        <label>Category</label>
                        <select id="taskCategory">
                            <option>Personal</option>
                            <option>College</option>
                            <option>Work</option>
                        </select>
                    </div>

                    <div>
                        <label>Priority</label>
                        <select id="taskPriority">
                            <option>Low</option>
                            <option selected>Medium</option>
                            <option>High</option>
                        </select>
                    </div>
                </div>

                <label>Due Date</label>
                <input type="date" id="taskDueDate">

                <button type="submit" class="submit-btn">Create Task</button>

            </form>
        </div>
    </div>
    <div id="toastContainer" class="toast-container"></div>
    <script src="js/app.js"></script>
     
</body>
</html>