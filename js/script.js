// Add Task Form
document.getElementById("addTaskForm").addEventListener("submit", async (e) => {
  e.preventDefault()

  const title = document.getElementById("taskTitle").value.trim()
  const description = document.getElementById("taskDescription").value.trim()

  if (!title) {
    alert("Please enter a task title")
    return
  }

  const formData = new FormData()
  formData.append("title", title)
  formData.append("description", description)

  try {
    const response = await fetch("api/add_task.php", {
      method: "POST",
      body: formData,
    })

    const data = await response.json()

    if (data.success) {
      // Clear form
      document.getElementById("taskTitle").value = ""
      document.getElementById("taskDescription").value = ""

      // Reload tasks
      location.reload()
    } else {
      alert("Error: " + data.message)
    }
  } catch (error) {
    console.error("Error:", error)
    alert("An error occurred")
  }
})

// Toggle Task Completion
document.querySelectorAll(".task-checkbox").forEach((checkbox) => {
  checkbox.addEventListener("change", async function () {
    const taskId = this.getAttribute("data-task-id")
    const formData = new FormData()
    formData.append("task_id", taskId)

    try {
      const response = await fetch("api/toggle_task.php", {
        method: "POST",
        body: formData,
      })

      const data = await response.json()

      if (data.success) {
        location.reload()
      } else {
        alert("Error: " + data.message)
      }
    } catch (error) {
      console.error("Error:", error)
      alert("An error occurred")
    }
  })
})

// Edit Task
document.querySelectorAll(".edit-task").forEach((button) => {
  button.addEventListener("click", function () {
    const taskId = this.getAttribute("data-task-id")
    const title = this.getAttribute("data-title")
    const description = this.getAttribute("data-description")

    document.getElementById("editTaskId").value = taskId
    document.getElementById("editTaskTitle").value = title
    document.getElementById("editTaskDescription").value = description

    const editModal = document.getElementById("editModal")
    new bootstrap.Modal(editModal).show()
  })
})

// Save Edit
document.getElementById("saveEditBtn").addEventListener("click", async () => {
  const taskId = document.getElementById("editTaskId").value
  const title = document.getElementById("editTaskTitle").value.trim()
  const description = document.getElementById("editTaskDescription").value.trim()

  if (!title) {
    alert("Please enter a task title")
    return
  }

  const formData = new FormData()
  formData.append("task_id", taskId)
  formData.append("title", title)
  formData.append("description", description)

  try {
    const response = await fetch("api/update_task.php", {
      method: "POST",
      body: formData,
    })

    const data = await response.json()

    if (data.success) {
      const editModal = document.getElementById("editModal")
      new bootstrap.Modal(editModal).hide()
      location.reload()
    } else {
      alert("Error: " + data.message)
    }
  } catch (error) {
    console.error("Error:", error)
    alert("An error occurred")
  }
})

// Delete Task
document.querySelectorAll(".delete-task").forEach((button) => {
  button.addEventListener("click", async function () {
    if (!confirm("Are you sure you want to delete this task?")) {
      return
    }

    const taskId = this.getAttribute("data-task-id")
    const formData = new FormData()
    formData.append("task_id", taskId)

    try {
      const response = await fetch("api/delete_task.php", {
        method: "POST",
        body: formData,
      })

      const data = await response.json()

      if (data.success) {
        document.querySelector(`[data-task-id="${taskId}"]`).remove()
        location.reload()
      } else {
        alert("Error: " + data.message)
      }
    } catch (error) {
      console.error("Error:", error)
      alert("An error occurred")
    }
  })
})

/** @type {any} */
const bootstrap = window.bootstrap
