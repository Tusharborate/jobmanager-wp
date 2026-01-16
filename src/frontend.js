import domReady from "@wordpress/dom-ready";
import { createRoot, useState, useEffect } from "@wordpress/element";
import { Spinner } from "@wordpress/components"; // Import the WP Spinner

const JobBoard = () => {
  const [jobs, setJobs] = useState([]);
  const [searchTerm, setSearchTerm] = useState("");
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const query = `
            query GetJobs {
                allJobs {
                    title
                    company
                    description
                }
            }
        `;

    fetch(window.appData.graphqlUrl, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ query }),
    })
      .then((res) => res.json())
      .then((response) => {
        if (response.data && response.data.allJobs) {
          setJobs(response.data.allJobs);
        }
        setLoading(false);
      })
      .catch(() => setLoading(false));
  }, []);

  const filteredJobs = jobs.filter(
    (job) =>
      job.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
      job.company.toLowerCase().includes(searchTerm.toLowerCase())
  );

  return (
    <div
      className="job-board-wrapper"
      style={{
        padding: "20px",
        backgroundColor: "#f9f9f9",
        borderRadius: "10px",
      }}
    >
      <input
        type="text"
        placeholder="Filter jobs..."
        value={searchTerm}
        onChange={(e) => setSearchTerm(e.target.value)}
        style={{
          width: "100%",
          padding: "12px",
          marginBottom: "20px",
          border: "1px solid #ccc",
          borderRadius: "5px",
        }}
      />

      {loading ? (
        <div
          style={{ display: "flex", justifyContent: "center", padding: "40px" }}
        >
          <Spinner /> <span>Loading Jobs...</span>
        </div>
      ) : (
        <div className="jobs-list">
          {filteredJobs.length > 0 ? (
            filteredJobs.map((job, index) => (
              <div
                key={index}
                style={{
                  background: "#fff",
                  padding: "20px",
                  marginBottom: "15px",
                  borderLeft: "5px solid #0073aa",
                  boxShadow: "0 2px 4px rgba(0,0,0,0.1)",
                }}
              >
                <h3 style={{ margin: "0 0 10px 0", color: "#0073aa" }}>
                  {job.title}
                </h3>
                <p style={{ fontWeight: "bold", margin: "0 0 5px 0" }}>
                  {job.company}
                </p>
                <p style={{ color: "#666" }}>{job.description}</p>
              </div>
            ))
          ) : (
            <div
              style={{ textAlign: "center", padding: "20px", color: "#888" }}
            >
              <p>
                No jobs found for "<strong>{searchTerm}</strong>".
              </p>
            </div>
          )}
        </div>
      )}
    </div>
  );
};

domReady(() => {
  const rootEl = document.getElementById("job-board-frontend");
  if (rootEl) {
    createRoot(rootEl).render(<JobBoard />);
  }
});
