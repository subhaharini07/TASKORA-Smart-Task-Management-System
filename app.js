const API_URL = "api/tasks.php";

let tasks = [];
let editingTaskId = null;
let currentPage = "dashboard";
// Display notification messages
function showToast(message, type = "success") {

    const container = document.getElementById("toastContainer");

    if (!container) return;

    const toast = document.createElement("div");

    toast.className = `toast ${type}`;
    toast.textContent = message;

    container.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}
const taskList = document.getElementById("taskList");
const taskModal = document.getElementById("taskModal");
const taskForm = document.getElementById("taskForm");

// Load tasks from database
async function loadTasks() {
    try {
        const response = await fetch(API_URL);

        if (!response.ok) {
            throw new Error("Unable to load tasks");
        }

        tasks = await response.json();
        renderTasks();
        updateStats();

    } catch (error) {
        taskList.innerHTML = `
            <div class="empty-state">
                <h3>Unable to load tasks</h3>
                <p>Please check your database connection.</p>
            </div>
        `;
        console.error(error);
    }
}

// Display tasks
function renderTasks() {
    const search = document.getElementById("searchInput").value.toLowerCase();
    const statusFilter = document.getElementById("filterStatus").value;

    const filteredTasks = tasks.filter(task => {
        const matchesSearch =
            task.title.toLowerCase().includes(search) ||
            (task.description || "").toLowerCase().includes(search);

        const matchesStatus =
    (statusFilter === "All" || task.status === statusFilter) &&
    (currentPage === "dashboard" ||
     (currentPage === "mytasks" && task.status === "Pending") ||
     (currentPage === "completed" && task.status === "Completed"));

        return matchesSearch && matchesStatus;
    });

    if (filteredTasks.length === 0) {

    let emptyTitle = "No tasks yet";
    let emptyMessage = "Add your first task to get started.";

    if (currentPage === "mytasks") {
        emptyTitle = "No pending tasks!";
        emptyMessage = "You are all caught up. Great work!";
    }

    else if (currentPage === "completed") {
        emptyTitle = "No completed tasks yet!";
        emptyMessage = "Complete your tasks to see them here.";
    }

    else if (search !== "") {
        emptyTitle = "No tasks found";
        emptyMessage = "Try a different search keyword.";
    }

    taskList.innerHTML = `
        <div class="empty-state">
            <div>✦</div>
            <h3>${emptyTitle}</h3>
            <p>${emptyMessage}</p>
        </div>
    `;

    return;
}

    taskList.innerHTML = filteredTasks.map(task => `
        <div class="task-card">
            <div class="task-info">
                <h3>${escapeHTML(task.title)}</h3>
                <p>${escapeHTML(task.description || "No description")}</p>

                <div class="task-meta">
                    <span class="badge">${escapeHTML(task.category)}</span>
                    <span class="badge ${task.priority.toLowerCase()}">
                        ${escapeHTML(task.priority)} Priority
                    </span>
                    <span class="badge">${escapeHTML(task.status)}</span>
                    ${task.due_date ? `<span class="badge">Due: ${escapeHTML(task.due_date)}</span>` : ""}
                </div>
            </div>

            <div class="task-actions">
                <button onclick="toggleStatus(${Number(task.id)})">
                    ${task.status === "Completed" ? "Undo" : "✓ Done"}
                </button>
                <button onclick="editTask(${Number(task.id)})">Edit</button>
                <button onclick="deleteTask(${Number(task.id)})">Delete</button>
            </div>
        </div>
    `).join("");
}

// Prevent HTML injection when displaying user-entered text
function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

// Update dashboard numbers
function updateStats() {
    document.getElementById("totalCount").textContent = tasks.length;

    document.getElementById("pendingCount").textContent =
        tasks.filter(task => task.status === "Pending").length;

    document.getElementById("completedCount").textContent =
        tasks.filter(task => task.status === "Completed").length;
}

// Open form
function openTaskForm() {
    editingTaskId = null;
    taskForm.reset();
    document.querySelector(".modal-heading h2").textContent = "Create a Task";
    document.querySelector(".submit-btn").textContent = "Create Task";
    taskModal.classList.add("show");
}

// Close form
function closeTaskForm() {
    taskModal.classList.remove("show");
    editingTaskId = null;
}

// Add or update task
taskForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const taskData = {
        title: document.getElementById("taskTitle").value.trim(),
        description: document.getElementById("taskDescription").value.trim(),
        category: document.getElementById("taskCategory").value,
        priority: document.getElementById("taskPriority").value,
        due_date: document.getElementById("taskDueDate").value || null
    };

    try {
        const url = editingTaskId
            ? `${API_URL}?id=${editingTaskId}`
            : API_URL;

        const response = await fetch(url, {
            method: editingTaskId ? "PUT" : "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(taskData)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Unable to save task");
        }
        showToast(
    editingTaskId
        ? "Task updated successfully!"
        : "Task created successfully!"
);
        closeTaskForm();
        await loadTasks();

    } catch (error) {
        alert(error.message);
    }
});

// Edit task
function editTask(id) {
    const task = tasks.find(item => Number(item.id) === id);
    if (!task) return;

    editingTaskId = id;

    document.getElementById("taskTitle").value = task.title;
    document.getElementById("taskDescription").value = task.description || "";
    document.getElementById("taskCategory").value = task.category;
    document.getElementById("taskPriority").value = task.priority;
    document.getElementById("taskDueDate").value = task.due_date || "";

    document.querySelector(".modal-heading h2").textContent = "Edit Task";
    document.querySelector(".submit-btn").textContent = "Save Changes";

    taskModal.classList.add("show");
}

// Delete task
async function deleteTask(id) {
    if (!confirm("Are you sure you want to delete this task?")) return;

    try {
        const response = await fetch(`${API_URL}?id=${id}`, {
            method: "DELETE"
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Unable to delete task");
        }
        showToast("Task deleted successfully!");
        await loadTasks();

    } catch (error) {
        alert(error.message);
    }
}

// Mark task as completed or pending
async function toggleStatus(id) {
    const task = tasks.find(item => Number(item.id) === id);
    if (!task) return;

    try {
        const response = await fetch(`${API_URL}?id=${id}`, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                status: task.status === "Completed" ? "Pending" : "Completed"
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Unable to update task");
        }
        showToast("Task status updated!");
        await loadTasks();

    } catch (error) {
        alert(error.message);
    }
}

// Search and filter
document.getElementById("searchInput").addEventListener("input", renderTasks);
document.getElementById("filterStatus").addEventListener("change", renderTasks);

// Load tasks when page opens
loadTasks();
// Clear search input
document.getElementById("clearSearch").addEventListener("click", function () {
    document.getElementById("searchInput").value = "";
    renderTasks();
});
// Sidebar navigation
document.querySelectorAll(".nav-link").forEach(link => {
    link.addEventListener("click", function(event) {
        event.preventDefault();

        currentPage = this.dataset.page;

        document.querySelectorAll(".nav-link").forEach(item => {
            item.classList.remove("active");
        });

        this.classList.add("active");

        document.querySelector(".topbar h1").textContent =
            currentPage === "dashboard" ? "My Dashboard" :
            currentPage === "mytasks" ? "My Tasks" :
            "Completed Tasks";

        document.querySelector(".section-heading h2").textContent =
            currentPage === "dashboard" ? "My Tasks" :
            currentPage === "mytasks" ? "My Tasks" :
            "Completed Tasks";

        renderTasks();
    });
});