import React, { useState } from "react";
import { createRoot } from "react-dom/client";
import axios from "axios";

function App() {
  const [domain, setDomain] = useState("");
  const [type, setType] = useState("domain");
  const [results, setResults] = useState(null);
  const [error, setError] = useState(null);
  const [loading, setLoading] = useState(false);

  const handleLookup = async (e) => {
    e.preventDefault();
    setError(null);
    setResults(null);
    setLoading(true);
    try {
      const res = await axios.post("/api/whois", { domain, type });
      setResults(res.data);
    } catch (err) {
      setError(err.response?.data?.error || "Failed to fetch data");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="container py-5">
      <div className="card shadow mx-auto" style={{ maxWidth: "700px" }}>
        <div className="card-body">
          <h3 className="card-title text-center mb-4">🌐 Whois Lookup Tool</h3>

          <form onSubmit={handleLookup} className="mb-3">
            <div className="mb-2">
              <input
                type="text"
                placeholder="Enter domain(s), e.g. amazon.com,google.com"
                value={domain}
                onChange={(e) => setDomain(e.target.value)}
                className="form-control"
              />
            </div>

            <div className="mb-3">
              <select
                value={type}
                onChange={(e) => setType(e.target.value)}
                className="form-select"
              >
                <option value="domain">Domain Information</option>
                <option value="contact">Contact Information</option>
              </select>
            </div>

            <button
              type="submit"
              disabled={loading}
              className="btn btn-primary w-100"
            >
              {loading ? (
                <>
                  <span
                    className="spinner-border spinner-border-sm me-2"
                    role="status"
                    aria-hidden="true"
                  ></span>
                  Searching...
                </>
              ) : (
                "Lookup"
              )}
            </button>
          </form>

          {error && <div className="alert alert-danger">{error}</div>}

          {results &&
            Object.entries(results).map(([domain, data]) => (
              <div key={domain} className="mb-4">
                <h5 className="mb-2">{domain}</h5>
                {data.error ? (
                  <div className="alert alert-warning">{data.error}</div>
                ) : (
                  <div className="table-responsive">
                    <table className="table table-bordered">
                      <tbody>
                        {Object.entries(data).map(([key, value]) => (
                          <tr key={key}>
                            <th>{key}</th>
                            <td>{value}</td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                )}
              </div>
            ))}
        </div>
      </div>
    </div>
  );
}

createRoot(document.getElementById("app")).render(<App />);
