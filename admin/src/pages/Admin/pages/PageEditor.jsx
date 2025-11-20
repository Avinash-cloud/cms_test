import React, { useEffect, useRef, useState } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import {
  createPage,
  updatePage,
  fetchPage,
} from '../../../features/pages/pagesSlice';
import { useNavigate, useParams } from 'react-router-dom';
import ReactQuill from 'react-quill';
import 'react-quill/dist/quill.snow.css';

import { uploadMediaApi } from '../../../api/media';
import AdminLayout from '../../../components/AdminLayout';

export default function PageEditor() {
  const { id } = useParams();
  const dispatch = useDispatch();
  const navigate = useNavigate();

  const { page } = useSelector((s) => s.pages);

  const [title, setTitle] = useState('');
  const [slug, setSlug] = useState('');
  const [content, setContent] = useState('');
  const [isPublished, setIsPublished] = useState(false);
  const [publishedAt, setPublishedAt] = useState('');

  const [metaTitle, setMetaTitle] = useState('');
  const [metaDescription, setMetaDescription] = useState('');
  const [metaImage, setMetaImage] = useState('');

  useEffect(() => {
    if (id) dispatch(fetchPage(id));
  }, [id]);

  useEffect(() => {
    if (page && id) {
      setTitle(page.title);
      setSlug(page.slug);
      setContent(page.content);
      setIsPublished(page.is_published);
      setPublishedAt(page.published_at || '');

      setMetaTitle(page.meta_title || '');
      setMetaDescription(page.meta_description || '');
      setMetaImage(page.meta_image || '');
    }
  }, [page]);

  const handleSlug = (value) => {
    setTitle(value);
    setSlug(
      value
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/(^-|-$)+/g, '')
    );
  };

  const handleImageUpload = async (e) => {
    const file = e.target.files[0];
    if (!file) return;

    const form = new FormData();
    form.append('file', file);

    const res = await uploadMediaApi(form);
    setMetaImage(res.data.url);
  };

  const handleSubmit = () => {
    const data = {
      title,
      slug,
      content,
      is_published: isPublished,
      published_at: isPublished ? new Date() : null,
      meta_title: metaTitle,
      meta_description: metaDescription,
      meta_image: metaImage,
    };

    if (id) {
      dispatch(updatePage({ id, data })).then(() =>
        navigate('/admin/pages')
      );
    } else {
      dispatch(createPage(data)).then(() =>
        navigate('/admin/pages')
      );
    }
  };

  return (
    <AdminLayout>
      <div className="p-6">
        <h1 className="text-xl font-semibold mb-4">
          {id ? "Edit Page" : "Create Page"}
        </h1>

        <div className="space-y-4">

          {/* title */}
          <div>
            <label className="font-semibold">Title</label>
            <input
              className="border w-full p-2 mt-1"
              value={title}
              onChange={(e) => handleSlug(e.target.value)}
            />
          </div>

          {/* slug */}
          <div>
            <label className="font-semibold">Slug</label>
            <input
              className="border w-full p-2 mt-1"
              value={slug}
              onChange={(e) => setSlug(e.target.value)}
            />
          </div>

          {/* quill */}
          <div>
            <label className="font-semibold">Content</label>
            <ReactQuill value={content} onChange={setContent} className="mt-2" />
          </div>

          {/* publish */}
          <div className="flex items-center gap-3">
            <input
              type="checkbox"
              checked={isPublished}
              onChange={(e) => setIsPublished(e.target.checked)}
            />
            <label>Publish</label>
          </div>

          {/* SEO fields */}
          <div className="mt-6 p-4 border rounded">
            <h2 className="font-semibold mb-3">SEO Settings</h2>

            <label className="font-semibold block">Meta Title</label>
            <input
              className="border w-full p-2 mb-3"
              value={metaTitle}
              onChange={(e) => setMetaTitle(e.target.value)}
            />

            <label className="font-semibold block">Meta Description</label>
            <textarea
              className="border w-full p-2 mb-3"
              rows={3}
              value={metaDescription}
              onChange={(e) => setMetaDescription(e.target.value)}
            />

            <label className="font-semibold block">Meta Image</label>
            <input type="file" onChange={handleImageUpload} />

            {metaImage && (
              <img src={metaImage} alt="" className="h-24 mt-2 rounded" />
            )}
          </div>

          <button
            onClick={handleSubmit}
            className="bg-blue-600 text-white px-5 py-2 rounded"
          >
            {id ? "Update Page" : "Create Page"}
          </button>
        </div>
      </div>
    </AdminLayout>
  );
}
