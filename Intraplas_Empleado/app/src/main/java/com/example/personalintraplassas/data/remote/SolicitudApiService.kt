package com.example.personalintraplassas.data.remote

import okhttp3.MultipartBody
import okhttp3.RequestBody
import retrofit2.Response
import retrofit2.http.Header
import retrofit2.http.Multipart
import retrofit2.http.POST
import retrofit2.http.Part
import retrofit2.http.PartMap

interface SolicitudApiService {
    @Multipart
    @POST("api/mobile/solicitudes")
    suspend fun enviar(
        @Header("Authorization") authorization: String,
        @PartMap fields: Map<String, @JvmSuppressWildcards RequestBody>,
        @Part archivos: List<MultipartBody.Part>,
    ): Response<SolicitudResponse>
}
