import domReady from "@wordpress/dom-ready";
import { createRoot, useState, useEffect } from "@wordpress/element";
import apiFetch from "@wordpress/api-fetch";
import {
  TextControl,
  TextareaControl,
  Button,
  Notice,
  Spinner,
  Dashicon,
  Modal,
} from "@wordpress/components";

const JobManagerApp = () => {
  const [jobs, setJobs] = useState([]);
  const [loading, setLoading] = useState(true);
  const [editingJob, setEditingJob] = useState(null);
  const [jobData, setJobData] = useState({
    title: "",
    company: "",
    description: "",
  });
  const [status, setStatus] = useState(null);

  // Function to fetch jobs from the database
  const fetchJobs = () => {
    apiFetch({ path: "/job-manager/v1/jobs" }).then((data) => {
      setJobs(data);
      setLoading(false);
    });
  };

  const handleUpdate = (e) => {
    e.preventDefault();
    apiFetch({
      path: `/job-manager/v1/update/${editingJob.id}`,
      method: "PUT",
      data: editingJob,
    }).then(() => {
      setJobs(jobs.map((j) => (j.id === editingJob.id ? editingJob : j)));
      setEditingJob(null);
      setStatus({ type: "success", message: "Job updated!" });
    });
  };

  // Load jobs on initial component mount
  useEffect(() => {
    fetchJobs();
  }, []);

  const handleSubmit = (e) => {
    e.preventDefault();
    apiFetch({
      path: "/job-manager/v1/save",
      method: "POST",
      data: jobData,
    })
      .then(() => {
        setStatus({ type: "success", message: "Job saved successfully!" });
        setJobData({ title: "", company: "", description: "" });
        fetchJobs(); // <--- This refreshes the list immediately
      })
      .catch((err) => setStatus({ type: "error", message: err.message }));
  };

  const handleDelete = (id) => {
    if (!confirm("Are you sure you want to delete this job?")) return;

    apiFetch({
      path: `/job-manager/v1/delete/${id}`,
      method: "DELETE",
    })
      .then(() => {
        // Update the local state to remove the job instantly
        setJobs(jobs.filter((job) => job.id !== id));
        setStatus({ type: "success", message: "Job deleted." });
      })
      .catch((err) => {
        setStatus({ type: "error", message: "Failed to delete job." });
      });
  };

  return (
    <div className="wrap">
      <h1>Job Manager</h1>

      {/* List Section */}
      <div
        style={{
          marginBottom: "40px",
          background: "#fff",
          padding: "20px",
          border: "1px solid #ccd0d4",
        }}
      >
        <h2>Existing Jobs</h2>
        {loading ? (
          <Spinner />
        ) : (
          <table className="wp-list-table widefat fixed striped">
            <thead>
              <tr>
                <th>Title</th>
                <th>Company</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              {jobs.length === 0 && (
                <tr>
                  <td colSpan="3">No jobs found.</td>
                </tr>
              )}
              {jobs.map((job) => (
                <tr key={job.id}>
                  <td>
                    <strong>{job.title}</strong>
                  </td>
                  <td>{job.company}</td>
                  <td>{job.company}</td>
                  <td>
                    <Button isDestructive onClick={() => handleDelete(job.id)}>
                      Delete
                    </Button>
                    <Button
                      isSecondary
                      onClick={() => setEditingJob(job)}
                      style={{ marginRight: "5px" }}
                    >
                      Edit
                    </Button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>

      {/* Form Section */}
      {/* EDIT MODAL */}
      {editingJob && (
        <Modal title="Edit Job" onRequestClose={() => setEditingJob(null)}>
          <form onSubmit={handleUpdate}>
            <TextControl
              label="Title"
              value={editingJob.title}
              onChange={(val) => setEditingJob({ ...editingJob, title: val })}
            />
            <TextControl
              label="Company"
              value={editingJob.company}
              onChange={(val) => setEditingJob({ ...editingJob, company: val })}
            />
            <TextareaControl
              label="Description"
              value={editingJob.description}
              onChange={(val) =>
                setEditingJob({ ...editingJob, description: val })
              }
            />
            <div style={{ marginTop: "20px" }}>
              <Button isPrimary type="submit">
                Update Job
              </Button>
              <Button isTertiary onClick={() => setEditingJob(null)}>
                Cancel
              </Button>
            </div>
          </form>
        </Modal>
      )}

      <div
        style={{
          background: "#fff",
          padding: "20px",
          border: "1px solid #ccd0d4",
        }}
      >
        <h2>Add New Job</h2>
        {status && (
          <Notice status={status.type} onRemove={() => setStatus(null)}>
            {status.message}
          </Notice>
        )}
        <form onSubmit={handleSubmit}>
          <TextControl
            label="Job Title"
            value={jobData.title}
            onChange={(val) => setJobData({ ...jobData, title: val })}
            required
          />
          <TextControl
            label="Company"
            value={jobData.company}
            onChange={(val) => setJobData({ ...jobData, company: val })}
            required
          />
          <TextareaControl
            label="Description"
            value={jobData.description}
            onChange={(val) => setJobData({ ...jobData, description: val })}
          />
          <Button isPrimary type="submit">
            Save Job
          </Button>
        </form>
      </div>
    </div>
  );
};

domReady(() => {
  const rootElement = document.getElementById("job-manager-app");
  if (rootElement) {
    createRoot(rootElement).render(<JobManagerApp />);
  }
});
