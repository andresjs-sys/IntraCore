package com.example.personalintraplassas.data.repository

import android.content.Context
import com.example.personalintraplassas.data.local.SessionManager
import com.example.personalintraplassas.data.remote.SolicitudApiService
import com.example.personalintraplassas.data.remote.SolicitudPayload
import com.example.personalintraplassas.data.remote.SolicitudResponse
import com.example.personalintraplassas.data.remote.UriRequestBody
import com.google.gson.Gson
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.MultipartBody
import okhttp3.RequestBody
import okhttp3.RequestBody.Companion.toRequestBody
import java.io.IOException

sealed class SolicitudResult {
    data object Success : SolicitudResult()
    data class Error(val message: String) : SolicitudResult()
}

class SolicitudRepository(
    context: Context,
    private val apiService: SolicitudApiService,
    private val sessionManager: SessionManager,
) {
    private val contentResolver = context.applicationContext.contentResolver

    suspend fun enviar(payload: SolicitudPayload): SolicitudResult {
        val token = sessionManager.getToken()
        if (token.isNullOrBlank()) {
            return SolicitudResult.Error("La sesión expiró. Inicia sesión nuevamente.")
        }

        return try {
            val response = apiService.enviar(
                authorization = "Bearer $token",
                fields = payload.toFields(),
                archivos = payload.archivos.map { archivo ->
                    MultipartBody.Part.createFormData(
                        "soportes[]",
                        archivo.nombre,
                        UriRequestBody(
                            contentResolver,
                            archivo.uri,
                            contentResolver.getType(archivo.uri),
                        ),
                    )
                },
            )
            if (response.isSuccessful) {
                SolicitudResult.Success
            } else {
                SolicitudResult.Error(parseError(response.code(), response.errorBody()?.string()))
            }
        } catch (_: IOException) {
            SolicitudResult.Error("No hay conexión con el servidor. Verifica tu red.")
        } catch (exception: IllegalStateException) {
            SolicitudResult.Error(exception.message ?: "No se pudo leer un archivo adjunto.")
        } catch (_: Exception) {
            SolicitudResult.Error("No se pudo enviar la solicitud. Intenta nuevamente.")
        }
    }

    private fun SolicitudPayload.toFields(): Map<String, RequestBody> {
        val values = mutableMapOf<String, String>()
        values["tipo_solicitud"] = tipoSolicitud
        fechaInicio?.let { values["fecha_inicio"] = it }
        fechaFin?.let { values["fecha_fin"] = it }
        motivo?.let { values["motivo"] = it }
        origen?.let { values["origen"] = it }
        horas?.let { values["horas"] = it.toString() }
        motivoRetiro?.let { values["motivo_retiro"] = it }
        valorRetiro?.let { values["valor_retiro"] = it.toString() }
        fondoCesantias?.let { values["fondo_cesantias"] = it }
        return values.mapValues { it.value.toRequestBody("text/plain".toMediaType()) }
    }

    private fun parseError(code: Int, body: String?): String {
        val parsed = try {
            Gson().fromJson(body, SolicitudResponse::class.java)
        } catch (_: Exception) {
            null
        }
        return parsed?.errors?.values?.flatten()?.firstOrNull()
            ?: parsed?.message
            ?: if (code == 401) {
                "La sesión expiró. Inicia sesión nuevamente."
            } else {
                "No se pudo enviar la solicitud (código $code)."
            }
    }
}
