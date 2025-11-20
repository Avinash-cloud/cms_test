import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import { fetchPostsApi, createPostApi, updatePostApi, togglePublishApi, fetchPostApi } from '../../api/posts';

export const fetchPosts = createAsyncThunk('posts/fetchPosts', async (page = 1) => {
  const res = await fetchPostsApi(page);
  return res.data;
});

export const fetchPost = createAsyncThunk(
  'posts/fetchPost',
  async (idOrSlug) => {
    const res = await fetchPostApi(idOrSlug);
    return res.data;
  }
);

export const createPost = createAsyncThunk('posts/createPost', async (payload) => {
  const res = await createPostApi(payload);
  return res.data;
});

export const updatePost = createAsyncThunk('posts/updatePost', async ({ id, payload }) => {
  const res = await updatePostApi(id, payload);
  return res.data;
});

export const togglePublish = createAsyncThunk('posts/togglePublish', async (id) => {
  const res = await togglePublishApi(id);
  return res.data;
});

const postsSlice = createSlice({
  name: 'posts',
  initialState: { items: [], meta: {}, status: 'idle' },
  reducers: {},
  extraReducers: (builder) => {
    builder
      .addCase(fetchPosts.fulfilled, (s, a) => {
        s.items = a.payload.data ?? a.payload;
        s.meta = a.payload.meta ?? {};
        s.status = 'succeeded';
      })
      .addCase(createPost.fulfilled, (s, a) => {
        s.items.unshift(a.payload);
      })
      .addCase(updatePost.fulfilled, (s, a) => {
        s.items = s.items.map(p => (p.id === a.payload.id ? a.payload : p));
      })
      .addCase(togglePublish.fulfilled, (s, a) => {
        s.items = s.items.map(p => (p.id === a.payload.post?.id ? a.payload.post : p));
      });
  },
});

export default postsSlice.reducer;
