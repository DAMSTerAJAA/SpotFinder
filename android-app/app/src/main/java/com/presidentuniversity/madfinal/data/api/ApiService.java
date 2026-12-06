package com.presidentuniversity.madfinal.data.api;

import com.presidentuniversity.madfinal.data.model.ApiResponse;
import com.presidentuniversity.madfinal.data.model.AuthPayload;
import com.presidentuniversity.madfinal.data.model.Category;
import com.presidentuniversity.madfinal.data.model.FacilityItem;
import com.presidentuniversity.madfinal.data.model.MePayload;
import com.presidentuniversity.madfinal.data.model.PlaceDetail;
import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.data.model.RatingAspectMeta;
import com.presidentuniversity.madfinal.data.model.Review;

import java.util.List;
import java.util.Map;

import retrofit2.Call;
import retrofit2.http.Body;
import retrofit2.http.DELETE;
import retrofit2.http.GET;
import retrofit2.http.Multipart;
import retrofit2.http.POST;
import retrofit2.http.PUT;
import retrofit2.http.Part;
import retrofit2.http.PartMap;
import retrofit2.http.Path;
import retrofit2.http.Query;

import okhttp3.MultipartBody;
import okhttp3.RequestBody;

@SuppressWarnings("unused")
public interface ApiService {

    @POST("auth/register")
    Call<ApiResponse<AuthPayload>> register(@Body Map<String, Object> body);

    @POST("auth/login")
    Call<ApiResponse<AuthPayload>> login(@Body Map<String, Object> body);

    @POST("auth/logout")
    Call<ApiResponse<Object>> logout();

    @GET("auth/me")
    Call<ApiResponse<MePayload>> me();

    @GET("places")
    Call<ApiResponse<List<PlaceSummary>>> places(
            @Query("q") String q,
            @Query("category") String category,
            @Query("price_max") Integer priceMax,
            @Query("sort") String sort,
            @Query("facilities[]") List<String> facilities,
            @Query("page") int page,
            @Query("per_page") int perPage
    );

    @GET("places/{slug}")
    Call<ApiResponse<PlaceDetail>> place(@Path("slug") String slug);

    @GET("places/{slug}/reviews")
    Call<ApiResponse<List<Review>>> placeReviews(@Path("slug") String slug, @Query("page") int page);

    @POST("places/{slug}/reviews")
    Call<ApiResponse<Review>> createReview(@Path("slug") String slug, @Body Map<String, Object> body);

    /** Varian multipart: dipakai saat review menyertakan foto (maks 1 MB). */
    @Multipart
    @POST("places/{slug}/reviews")
    Call<ApiResponse<Review>> createReviewWithPhoto(@Path("slug") String slug,
                                                    @PartMap Map<String, RequestBody> parts,
                                                    @Part MultipartBody.Part photo);

    @PUT("reviews/{id}")
    Call<ApiResponse<Review>> updateReview(@Path("id") int id, @Body Map<String, Object> body);

    /**
     * Update review + foto.
     *
     * Sengaja memakai POST + `_method=PUT` (method spoofing): PHP tidak mengisi
     * $_POST untuk body multipart pada request PUT, sehingga validasi akan
     * menganggap `ratings` tidak dikirim (422).
     */
    @Multipart
    @POST("reviews/{id}")
    Call<ApiResponse<Review>> updateReviewWithPhoto(@Path("id") int id,
                                                    @PartMap Map<String, RequestBody> parts,
                                                    @Part MultipartBody.Part photo);

    @DELETE("reviews/{id}")
    Call<ApiResponse<Object>> deleteReview(@Path("id") int id);

    @POST("reviews/{id}/report")
    Call<ApiResponse<Object>> reportReview(@Path("id") int reviewId, @Body Map<String, Object> body);

    @GET("me/reviews")
    Call<ApiResponse<List<Review>>> myReviews(@Query("page") int page);

    @GET("favorites")
    Call<ApiResponse<List<PlaceSummary>>> favorites(@Query("page") int page);

    @POST("favorites/{slug}")
    Call<ApiResponse<Object>> addFavorite(@Path("slug") String slug);

    @DELETE("favorites/{slug}")
    Call<ApiResponse<Object>> removeFavorite(@Path("slug") String slug);

    @GET("meta/categories")
    Call<ApiResponse<List<Category>>> categories();

    @GET("meta/facilities")
    Call<ApiResponse<List<FacilityItem>>> facilities();

    @GET("meta/aspects")
    Call<ApiResponse<List<RatingAspectMeta>>> ratingAspects();
}
