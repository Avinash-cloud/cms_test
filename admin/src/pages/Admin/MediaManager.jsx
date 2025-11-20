import React, { useEffect, useState } from "react";
import AdminLayout from "../../components/AdminLayout";
import {
  uploadMediaApi,
  fetchMediaApi,
  deleteMediaApi,
} from "../../api/media";

export default function MediaManager() {
  const [files, setFiles] = useState([]);
  const [media, setMedia] = useState([]);
  const [page, setPage] = useState(1);
  const baseURL = "https://crm.avinashpurohit.com ";

  const loadMedia = async (p = 1) => {
    const res = await fetchMediaApi(p);
    const mapped = res.data.data.map(m => ({
      ...m,
      fullUrl: m.url.startsWith("http") ? m.url : `${baseURL}${m.url}`,
    }));
    setMedia(mapped);
  };

  useEffect(() => {
    loadMedia(page);
  }, [page]);

  const onSelect = (e) => setFiles(Array.from(e.target.files));

  const onUpload = async () => {
    for (const f of files) {
      await uploadMediaApi(f);
    }
    setFiles([]);
    loadMedia(page);
  };

  const onDelete = async (id) => {
    if (!confirm("Delete this media?")) return;

    await deleteMediaApi(id);
    loadMedia(page);
  };

  return (
    <AdminLayout>
      <h1 className="text-2xl mb-4">Media Manager</h1>

      <div className="mb-4 flex gap-2">
        <input type="file" multiple onChange={onSelect} />
        <button
          onClick={onUpload}
          className="bg-blue-600 text-white px-3 py-1 rounded"
        >
          Upload
        </button>
      </div>

      <div className="grid grid-cols-4 gap-4">
        {media.map((m) => (
          <div key={m.id} className="border p-2 relative">
            <img
              src={m.fullUrl}
              alt=""
              className="w-full h-40 object-cover"
            />
            <button
              onClick={() => onDelete(m.id)}
              className="absolute top-1 right-1 bg-red-600 text-white text-xs px-2 py-1 rounded"
            >
              Delete
            </button>
            <p className="text-sm break-all mt-2">{m.fullUrl}</p>
          </div>
        ))}
      </div>
    </AdminLayout>
  );
}
