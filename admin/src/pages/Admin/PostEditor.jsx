import React, { useEffect, useState, useRef } from 'react';
import AdminLayout from '../../components/AdminLayout';
import { useParams, useNavigate } from 'react-router-dom';
import ReactQuill from 'react-quill';
import 'react-quill/dist/quill.snow.css';
import { createPost, updatePost, fetchPost } from '../../features/posts/postsSlice';
import { useDispatch } from 'react-redux';
import { uploadMediaApi } from '../../api/media';

export default function PostEditor() {
  const { id } = useParams();
  const navigate = useNavigate();
  const dispatch = useDispatch();

  // -----------------------------
  // All Fields
  // -----------------------------
  const [title, setTitle] = useState('');
  const [slug, setSlug] = useState('');
  const [excerpt, setExcerpt] = useState('');
  const [content, setContent] = useState('');
  const [categoryId, setCategoryId] = useState('');

  // NEW SEO META FIELDS
  const [metaTitle, setMetaTitle] = useState('');
  const [metaDescription, setMetaDescription] = useState('');
  const [metaImage, setMetaImage] = useState('');

  const quillRef = useRef(null);

  // ------------------------------------
  // Load post data in edit mode
  // ------------------------------------
  useEffect(() => {
    if (!id) return;

    dispatch(fetchPost(id))
      .unwrap()
      .then((post) => {
        setTitle(post.data.title || '');
        setSlug(post.data.slug || '');
        setExcerpt(post.data.excerpt || '');
        setContent(post.data.content || '');
        // setCategoryId(post.data.category_id || '');

        // META
        setMetaTitle(post.data.meta_title || '');
        setMetaDescription(post.data.meta_description || '');
        setMetaImage(post.data.meta_image || '');
      })
      .catch(() => navigate('/admin/posts'));
  }, [id, dispatch, navigate]);

  // ------------------------------------
  // Handle Quill Image Upload
  // ------------------------------------
  const imageHandler = async () => {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.click();

    input.onchange = async () => {
      const file = input.files?.[0];
      if (!file) return;

      const res = await uploadMediaApi(file);
      const editor = quillRef.current?.getEditor();
      if (!editor) return;

      const range = editor.getSelection(true);
      if (!range) return;

      editor.insertEmbed(range.index, 'image', res.data.url);
    };
  };

  const modules = {
    toolbar: {
      container: [
        [{ header: [1, 2, 3, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ list: 'ordered' }, { list: 'bullet' }],
        ['link', 'image', 'code-block'],
        ['clean'],
      ],
      handlers: { image: imageHandler },
    },
  };

  // ------------------------------------
  // Save Post
  // ------------------------------------
  const onSave = async (e) => {
    e.preventDefault();

    const payload = {
      title,
      slug,
      excerpt,
      content,
      category_id: categoryId,
      meta_title: metaTitle,
      meta_description: metaDescription,
      meta_image: metaImage,
    };

    if (id) {
      await dispatch(updatePost({ id, payload }));
    } else {
      await dispatch(createPost(payload));
    }

    navigate('/admin/blog');
  };

  // ------------------------------------
  // UI
  // ------------------------------------
  return (
    <AdminLayout>
      <div className="max-w-4xl mx-auto p-6 bg-white shadow rounded-lg">
        <h1 className="text-3xl font-bold mb-6">{id ? 'Edit' : 'New'} Blog</h1>

        <form onSubmit={onSave} className="space-y-5">

          {/* Title */}
          <input
            value={title}
            onChange={(e) => setTitle(e.target.value)}
            placeholder="Post Title"
            className="w-full border border-gray-300 p-3 rounded"
          />

          {/* Slug */}
          <input
            value={slug}
            onChange={(e) => setSlug(e.target.value)}
            placeholder="Slug"
            className="w-full border border-gray-300 p-3 rounded"
          />

          {/* Excerpt */}
          <textarea
            value={excerpt}
            onChange={(e) => setExcerpt(e.target.value)}
            placeholder="Excerpt (short summary)"
            className="w-full border border-gray-300 p-3 rounded h-24"
          />

          {/* Category ID */}
          {/* <input
            value={categoryId}
            onChange={(e) => setCategoryId(e.target.value)}
            placeholder="Category ID"
            className="w-full border border-gray-300 p-3 rounded"
          /> */}

          {/* Meta Title */}
          <input
            value={metaTitle}
            onChange={(e) => setMetaTitle(e.target.value)}
            placeholder="Meta Title"
            className="w-full border border-gray-300 p-3 rounded"
          />

          {/* Meta Description */}
          <textarea
            value={metaDescription}
            onChange={(e) => setMetaDescription(e.target.value)}
            placeholder="Meta Description"
            className="w-full border border-gray-300 p-3 rounded h-24"
          />

          {/* Meta Image */}
          <input
            value={metaImage}
            onChange={(e) => setMetaImage(e.target.value)}
            placeholder="Meta Image URL"
            className="w-full border border-gray-300 p-3 rounded"
          />

          {/* Editor */}
          <div className="border border-gray-300 rounded">
          <ReactQuill value={content} onChange={setContent} className="mt-2" />
          </div>

          <div className="flex justify-end">
            <button
              type="submit"
              className="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded"
            >
              Save Post
            </button>
          </div>
        </form>
      </div>
    </AdminLayout>
  );
}
