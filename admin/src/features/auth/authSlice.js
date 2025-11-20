import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import { csrf, loginApi, meApi, logoutApi } from '../../api/auth';

// Thunks
export const login = createAsyncThunk(
    'auth/login',
    async ({ email, password }, { rejectWithValue }) => {
        try {
            await csrf();
            await loginApi(email, password);
            const { data } = await meApi();
            return data.user ?? data;
        } catch (err) {
            return rejectWithValue(err.response?.data || { message: 'Login failed' });
        }
    }
);

export const fetchMe = createAsyncThunk(
    'auth/fetchMe',
    async (_, { rejectWithValue }) => {
        try {
            const { data } = await meApi();
            return data.user ?? data;
        } catch (err) {
            return rejectWithValue(null);
        }
    }
);

export const logout = createAsyncThunk('auth/logout', async () => {
    await logoutApi();
});

// Slice
const authSlice = createSlice({
    name: 'auth',
    initialState: { user: null, status: 'idle', error: null },
    reducers: {},
    extraReducers: (builder) => {
        // LOGIN
        builder.addCase(login.pending, (state) => { state.status = 'loading'; state.error = null; });
        builder.addCase(login.fulfilled, (state, action) => { state.status = 'succeeded'; state.user = action.payload; });
        builder.addCase(login.rejected, (state, action) => { state.status = 'failed'; state.error = action.payload; });


        // FETCH ME
        builder.addCase(fetchMe.pending, (state) => { state.status = 'loading'; state.error = null; });
        builder.addCase(fetchMe.fulfilled, (state, action) => { state.status = 'succeeded'; state.user = action.payload; });
        builder.addCase(fetchMe.rejected, (state) => { state.status = 'failed'; state.user = null; });

        // LOGOUT
        builder.addCase(logout.fulfilled, (state) => { state.user = null; state.status = 'idle'; state.error = null; });


    },
});

export default authSlice.reducer;
