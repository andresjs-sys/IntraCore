package com.example.personalintraplassas.data.remote

import android.net.Uri
import com.google.gson.annotations.SerializedName

data class SolicitudPayload(
    val tipoSolicitud: String,
    val fechaInicio: String? = null,
    val fechaFin: String? = null,
    val motivo: String? = null,
    val origen: String? = null,
    val horas: Int? = null,
    val motivoRetiro: String? = null,
    val valorRetiro: Long? = null,
    val fondoCesantias: String? = null,
    val archivos: List<SolicitudArchivo> = emptyList(),
)

data class SolicitudArchivo(
    val uri: Uri,
    val nombre: String,
)

data class SolicitudResponse(
    @SerializedName("id")
    val id: Long? = null,
    @SerializedName("estado")
    val estado: String? = null,
    @SerializedName("message")
    val message: String? = null,
    @SerializedName("errors")
    val errors: Map<String, List<String>>? = null,
)
