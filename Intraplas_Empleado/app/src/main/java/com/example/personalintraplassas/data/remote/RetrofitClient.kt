package com.example.personalintraplassas.data.remote

import android.content.Context
import android.content.pm.ApplicationInfo
import com.example.personalintraplassas.BuildConfig
import okhttp3.Interceptor
import okhttp3.OkHttpClient
import okhttp3.Response
import okhttp3.logging.HttpLoggingInterceptor
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory
import java.io.IOException
import java.util.concurrent.TimeUnit

object RetrofitClient {

    private const val TURNOS_INTERNAL_HOST = "172.28.26.34"
    private const val TURNOS_PUBLIC_HOST = "181.48.114.84"
    private const val TURNOS_PORT = 5001
    private const val TURNOS_BASE_URL = "http://$TURNOS_PUBLIC_HOST:$TURNOS_PORT/"

    @Volatile
    private var authApiService: AuthApiService? = null

    @Volatile
    private var turnosApiService: TurnosApiService? = null

    @Volatile
    private var moduleCatalogApiService: ModuleCatalogApiService? = null

    @Volatile
    private var solicitudApiService: SolicitudApiService? = null

    fun getAuthApiService(context: Context): AuthApiService {
        return authApiService ?: synchronized(this) {
            authApiService ?: buildRetrofit(
                context.applicationContext,
                BuildConfig.MOBILE_API_BASE_URL,
                useDualNetworkFallback = false,
            )
                .create(AuthApiService::class.java)
                .also { authApiService = it }
        }
    }

    fun getTurnosApiService(context: Context): TurnosApiService {
        return turnosApiService ?: synchronized(this) {
            turnosApiService ?: buildRetrofit(context.applicationContext, TURNOS_BASE_URL, true)
                .create(TurnosApiService::class.java)
                .also { turnosApiService = it }
        }
    }

    fun getModuleCatalogApiService(context: Context): ModuleCatalogApiService {
        return moduleCatalogApiService ?: synchronized(this) {
            moduleCatalogApiService ?: buildRetrofit(
                context.applicationContext,
                BuildConfig.MODULES_API_BASE_URL,
                useDualNetworkFallback = false,
            )
                .create(ModuleCatalogApiService::class.java)
                .also { moduleCatalogApiService = it }
        }
    }

    fun getSolicitudApiService(context: Context): SolicitudApiService {
        return solicitudApiService ?: synchronized(this) {
            solicitudApiService ?: buildRetrofit(
                context.applicationContext,
                BuildConfig.MOBILE_API_BASE_URL,
                useDualNetworkFallback = false,
            )
                .create(SolicitudApiService::class.java)
                .also { solicitudApiService = it }
        }
    }

    private fun buildRetrofit(
        appContext: Context,
        baseUrl: String,
        useDualNetworkFallback: Boolean = true,
    ): Retrofit {
        val isDebuggable = (appContext.applicationInfo.flags and ApplicationInfo.FLAG_DEBUGGABLE) != 0
        val loggingInterceptor = HttpLoggingInterceptor().apply {
            level = if (isDebuggable) {
                HttpLoggingInterceptor.Level.BODY
            } else {
                HttpLoggingInterceptor.Level.NONE
            }
        }

        val clientBuilder = OkHttpClient.Builder()
        if (useDualNetworkFallback) {
            clientBuilder.addInterceptor(DualNetworkInterceptor())
        }
        val okHttpClient = clientBuilder
            .addInterceptor(loggingInterceptor)
            .connectTimeout(20, TimeUnit.SECONDS)
            .readTimeout(20, TimeUnit.SECONDS)
            .writeTimeout(20, TimeUnit.SECONDS)
            .build()

        return Retrofit.Builder()
            .baseUrl(baseUrl)
            .client(okHttpClient)
            .addConverterFactory(GsonConverterFactory.create())
            .build()
    }

    /**
     * Intenta primero por la red interna (172.28.26.34) con timeout rápido de 2s.
     * Si el teléfono está fuera de la red local (datos móviles), conmuta a la IP pública (181.48.114.84).
     */
    private class DualNetworkInterceptor : Interceptor {
        override fun intercept(chain: Interceptor.Chain): Response {
            val originalRequest = chain.request()

            val internalUrl = originalRequest.url.newBuilder()
                .host(TURNOS_INTERNAL_HOST)
                .port(TURNOS_PORT)
                .build()

            return try {
                chain
                    .withConnectTimeout(2, TimeUnit.SECONDS)
                    .proceed(originalRequest.newBuilder().url(internalUrl).build())
            } catch (_: IOException) {
                val publicUrl = originalRequest.url.newBuilder()
                    .host(TURNOS_PUBLIC_HOST)
                    .port(TURNOS_PORT)
                    .build()

                chain
                    .withConnectTimeout(20, TimeUnit.SECONDS)
                    .proceed(originalRequest.newBuilder().url(publicUrl).build())
            }
        }
    }
}