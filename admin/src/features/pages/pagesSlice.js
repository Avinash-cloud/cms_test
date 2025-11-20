import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import {
  fetchPagesApi,
  fetchPageApi,
  createPageApi,
  updatePageApi,
  deletePageApi,
} from '../../api/pages';

export const fetchPages = createAsyncThunk('pages/fetchPages', async () => {
  const res = await fetchPagesApi();
  return res.data.data;
});

export const fetchPage = createAsyncThunk('pages/fetchPage', async (idOrSlug) => {
  const res = await fetchPageApi(idOrSlug);
  return res.data.data;
});

export const createPage = createAsyncThunk('pages/createPage', async (data) => {
  const res = await createPageApi(data);
  return res.data.data;
});

export const updatePage = createAsyncThunk('pages/updatePage', async ({ id, data }) => {
  const res = await updatePageApi(id, data);
  return res.data.data;
});

export const deletePage = createAsyncThunk('pages/deletePage', async (id) => {
  await deletePageApi(id);
  return id;
});

const pagesSlice = createSlice({
  name: 'pages',
  initialState: {
    list: [],
    page: null,
    loading: false,
  },
  reducers: {},
  extraReducers: (builder) => {
    builder
      // list
      .addCase(fetchPages.pending, (state) => { state.loading = true; })
      .addCase(fetchPages.fulfilled, (state, action) => {
        state.loading = false;
        state.list = action.payload;
      })

      // one page
      .addCase(fetchPage.fulfilled, (state, action) => {
        state.page = action.payload;
      })

      // delete
      .addCase(deletePage.fulfilled, (state, action) => {
        state.list = state.list.filter((p) => p.id !== action.payload);
      });
  },
});

export default pagesSlice.reducer;
