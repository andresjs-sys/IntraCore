package com.example.personalintraplassas.ui.solicitar

import android.app.DatePickerDialog
import android.graphics.Color
import android.graphics.Typeface
import android.graphics.drawable.GradientDrawable
import android.os.Bundle
import android.text.InputType
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.ArrayAdapter
import android.widget.LinearLayout
import android.widget.TextView
import android.widget.Toast
import androidx.activity.result.contract.ActivityResultContracts
import androidx.core.content.ContextCompat
import androidx.core.view.setPadding
import androidx.fragment.app.Fragment
import androidx.lifecycle.lifecycleScope
import androidx.annotation.StringRes
import com.example.personalintraplassas.R
import com.example.personalintraplassas.data.local.SessionManager
import com.example.personalintraplassas.data.remote.RetrofitClient
import com.example.personalintraplassas.data.remote.SolicitudArchivo
import com.example.personalintraplassas.data.remote.SolicitudPayload
import com.example.personalintraplassas.data.repository.SolicitudRepository
import com.example.personalintraplassas.data.repository.SolicitudResult
import com.example.personalintraplassas.databinding.FragmentSolicitarBinding
import com.google.android.material.button.MaterialButton
import com.google.android.material.textfield.MaterialAutoCompleteTextView
import com.google.android.material.textfield.TextInputEditText
import com.google.android.material.textfield.TextInputLayout
import java.text.SimpleDateFormat
import java.util.Calendar
import java.util.Locale
import kotlinx.coroutines.launch

enum class RequestType(val key: String, @StringRes val titleRes: Int) {
    VACATIONS("vacaciones", R.string.request_type_vacations),
    PAID_LEAVE("permiso", R.string.request_type_paid_leave),
    DISABILITY("incapacidad", R.string.request_type_disability),
    SEVERANCE("cesantias", R.string.request_type_severance),
}

class SolicitarFragment : Fragment() {

    private var _binding: FragmentSolicitarBinding? = null
    private val binding get() = _binding!!
    private var selectedRequestType = RequestType.VACATIONS
    private var pendingFileSelection: PendingFileSelection? = null
    private val dateInputs = mutableMapOf<String, TextInputEditText>()
    private val textInputs = mutableMapOf<String, TextInputEditText>()
    private val dropdownInputs = mutableMapOf<String, MaterialAutoCompleteTextView>()
    private val selectedFiles = mutableMapOf<String, SolicitudArchivo>()

    private val documentPicker = registerForActivityResult(ActivityResultContracts.OpenDocument()) { uri ->
        val pending = pendingFileSelection
        if (uri != null && pending != null) {
            val name = queryDisplayName(uri) ?: getString(R.string.request_file_selected)
            pending.nameView.text = name
            selectedFiles[pending.key] = SolicitudArchivo(uri, name)
        }
        pendingFileSelection = null
    }

    override fun onCreateView(
        inflater: LayoutInflater,
        container: ViewGroup?,
        savedInstanceState: Bundle?,
    ): View {
        _binding = FragmentSolicitarBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)
        val types = RequestType.values()
        binding.actRequestType.setAdapter(
            ArrayAdapter(
                requireContext(),
                android.R.layout.simple_list_item_1,
                types.map { getString(it.titleRes) },
            ),
        )
        val requestedType = arguments?.getString(ARG_SELECTED_REQUEST_TYPE)
        val initialType = types.firstOrNull { it.key == requestedType } ?: RequestType.VACATIONS
        selectedRequestType = initialType
        binding.actRequestType.setText(getString(initialType.titleRes), false)
        renderFields(initialType)

        binding.actRequestType.setOnItemClickListener { _, _, position, _ ->
            types.getOrNull(position)?.let {
                selectedRequestType = it
                renderFields(it)
            }
        }
        binding.btnSubmitRequest.setOnClickListener { submitRequest() }
    }

    private fun submitRequest() {
        val payload = buildPayload() ?: return
        val repository = SolicitudRepository(
            requireContext(),
            RetrofitClient.getSolicitudApiService(requireContext()),
            SessionManager(requireContext()),
        )

        binding.btnSubmitRequest.isEnabled = false
        binding.btnSubmitRequest.setText(R.string.request_sending)
        viewLifecycleOwner.lifecycleScope.launch {
            when (val result = repository.enviar(payload)) {
                SolicitudResult.Success -> {
                    Toast.makeText(
                        requireContext(),
                        R.string.request_sent_success,
                        Toast.LENGTH_LONG,
                    ).show()
                    renderFields(selectedRequestType)
                }
                is SolicitudResult.Error -> {
                    Toast.makeText(requireContext(), result.message, Toast.LENGTH_LONG).show()
                }
            }
            if (isAdded && _binding != null) {
                binding.btnSubmitRequest.isEnabled = true
                binding.btnSubmitRequest.setText(R.string.request_submit)
            }
        }
    }

    private fun buildPayload(): SolicitudPayload? {
        val startDate = formattedDate(FIELD_START_DATE)
        val endDate = formattedDate(FIELD_END_DATE)
        val notes = text(FIELD_NOTES).takeIf { it.isNotBlank() }

        when (selectedRequestType) {
            RequestType.VACATIONS,
            RequestType.DISABILITY -> {
                if (startDate == null) return showValidationError("Selecciona la fecha de inicio.")
                if (endDate == null) return showValidationError("Selecciona la fecha final.")
                if (endDate < startDate) {
                    return showValidationError("La fecha final no puede ser anterior a la inicial.")
                }
            }
            RequestType.PAID_LEAVE -> {
                if (startDate == null) return showValidationError("Selecciona la fecha del permiso.")
            }
            RequestType.SEVERANCE -> Unit
        }

        return when (selectedRequestType) {
            RequestType.VACATIONS -> SolicitudPayload(
                tipoSolicitud = selectedRequestType.key,
                fechaInicio = startDate,
                fechaFin = endDate,
                motivo = notes,
            )
            RequestType.PAID_LEAVE -> SolicitudPayload(
                tipoSolicitud = selectedRequestType.key,
                fechaInicio = startDate,
                fechaFin = startDate,
                motivo = notes,
                horas = dropdown(FIELD_HOURS).toIntOrNull(),
                archivos = selectedFiles.values.toList(),
            )
            RequestType.DISABILITY -> {
                val support = selectedFiles[FILE_SUPPORT]
                    ?: return showValidationError("Adjunta el soporte de la incapacidad.")
                SolicitudPayload(
                    tipoSolicitud = selectedRequestType.key,
                    fechaInicio = startDate,
                    fechaFin = endDate,
                    motivo = notes,
                    origen = originValue(dropdown(FIELD_ORIGIN)),
                    archivos = listOf(support),
                )
            }
            RequestType.SEVERANCE -> {
                val amount = text(FIELD_AMOUNT)
                    .replace(".", "")
                    .replace(",", "")
                    .toLongOrNull()
                    ?: return showValidationError("Ingresa un valor válido a retirar.")
                val attachments = listOf(FILE_ID, FILE_PURCHASE, FILE_PROPERTY)
                    .mapNotNull(selectedFiles::get)
                if (attachments.size != 3) {
                    return showValidationError("Adjunta los tres documentos obligatorios.")
                }
                val reason = text(FIELD_REASON)
                if (reason.isBlank()) return showValidationError("Explica el motivo del retiro.")
                SolicitudPayload(
                    tipoSolicitud = selectedRequestType.key,
                    motivo = reason,
                    motivoRetiro = dropdown(FIELD_WITHDRAWAL_REASON),
                    valorRetiro = amount,
                    fondoCesantias = dropdown(FIELD_FUND),
                    archivos = attachments,
                )
            }
        }
    }

    private fun text(key: String): String = textInputs[key]?.text?.toString()?.trim().orEmpty()

    private fun dropdown(key: String): String =
        dropdownInputs[key]?.text?.toString()?.trim().orEmpty()

    private fun formattedDate(key: String): String? {
        val value = dateInputs[key]?.text?.toString()?.trim().orEmpty()
        if (value.isEmpty()) return null
        return runCatching {
            val parser = SimpleDateFormat("dd/MM/yyyy", Locale.forLanguageTag("es-CO")).apply {
                isLenient = false
            }
            SimpleDateFormat("yyyy-MM-dd", Locale.US).format(parser.parse(value)!!)
        }.getOrNull()
    }

    private fun originValue(label: String): String = when {
        label == getString(R.string.request_origin_work) -> "accidente_trabajo"
        label == getString(R.string.request_origin_maternity) -> "licencia_parental"
        else -> "enfermedad"
    }

    private fun showValidationError(message: String): SolicitudPayload? {
        Toast.makeText(requireContext(), message, Toast.LENGTH_LONG).show()
        return null
    }

    private fun renderFields(type: RequestType) {
        pendingFileSelection = null
        dateInputs.clear()
        textInputs.clear()
        dropdownInputs.clear()
        selectedFiles.clear()
        binding.requestFieldsContainer.removeAllViews()
        when (type) {
            RequestType.VACATIONS -> renderVacationFields()
            RequestType.PAID_LEAVE -> renderPaidLeaveFields()
            RequestType.DISABILITY -> renderDisabilityFields()
            RequestType.SEVERANCE -> renderSeveranceFields()
        }
    }

    private fun renderVacationFields() {
        addDateRow(
            R.string.request_start_date,
            R.string.request_end_date,
            FIELD_START_DATE,
            FIELD_END_DATE,
        )
        addNotice(R.string.request_vacation_calculation, "#E4F4EB", "#27965C")
        addTextField(
            R.string.request_motive_observations,
            R.string.request_optional,
            InputType.TYPE_CLASS_TEXT or InputType.TYPE_TEXT_FLAG_CAP_SENTENCES,
            FIELD_NOTES,
        )
        binding.tvApprovalRoute.setText(R.string.request_route_manager)
    }

    private fun renderPaidLeaveFields() {
        addDateField(R.string.request_date, FIELD_START_DATE)
        addDropdownField(
            R.string.request_hours,
            (1..8).map(Int::toString),
            initialValue = "1",
            key = FIELD_HOURS,
        )
        addTextField(
            R.string.request_motive_observations,
            R.string.request_optional,
            InputType.TYPE_CLASS_TEXT or InputType.TYPE_TEXT_FLAG_CAP_SENTENCES,
            FIELD_NOTES,
        )
        addFileField(R.string.request_support_optional, required = false, key = FILE_SUPPORT)
        binding.tvApprovalRoute.setText(R.string.request_route_manager)
    }

    private fun renderDisabilityFields() {
        addDropdownField(
            R.string.request_origin,
            listOf(
                getString(R.string.request_origin_general),
                getString(R.string.request_origin_work),
                getString(R.string.request_origin_maternity),
            ),
            initialValue = getString(R.string.request_origin_general),
            key = FIELD_ORIGIN,
        )
        addDateRow(
            R.string.request_start_date,
            R.string.request_end_date,
            FIELD_START_DATE,
            FIELD_END_DATE,
        )
        addNotice(R.string.request_disability_duration, "#E6F3FA", "#74AAB7")
        addTextField(
            R.string.request_motive_observations,
            R.string.request_optional,
            InputType.TYPE_CLASS_TEXT or InputType.TYPE_TEXT_FLAG_CAP_SENTENCES,
            FIELD_NOTES,
        )
        addFileField(R.string.request_support_required, required = true, key = FILE_SUPPORT)
        binding.tvApprovalRoute.setText(R.string.request_route_hr)
    }

    private fun renderSeveranceFields() {
        addDropdownField(
            R.string.request_withdrawal_reason,
            listOf(
                getString(R.string.request_withdrawal_housing),
                getString(R.string.request_withdrawal_improvements),
                getString(R.string.request_withdrawal_education),
            ),
            initialValue = getString(R.string.request_withdrawal_housing),
            key = FIELD_WITHDRAWAL_REASON,
        )
        val detailsRow = LinearLayout(requireContext()).apply {
            orientation = LinearLayout.HORIZONTAL
            weightSum = 2f
        }
        val amountField = createTextField(
            R.string.request_amount,
            R.string.request_amount_hint,
            InputType.TYPE_CLASS_NUMBER or InputType.TYPE_NUMBER_FLAG_DECIMAL,
            FIELD_AMOUNT,
        )
        val fundField = createDropdownField(
            R.string.request_fund,
            listOf(
                getString(R.string.request_fund_porvenir),
                getString(R.string.request_fund_proteccion),
                getString(R.string.request_fund_colfondos),
                getString(R.string.request_fund_skandia),
                getString(R.string.request_fund_fna),
            ),
            initialValue = getString(R.string.request_fund_colfondos),
            FIELD_FUND,
        )
        detailsRow.addView(amountField, weightedFieldParams())
        detailsRow.addView(fundField, weightedFieldParams(startMargin = 8))
        binding.requestFieldsContainer.addView(detailsRow, fieldContainerParams())
        addNotice(R.string.request_severance_balance, "#E6F3FA", "#74AAB7")
        addTextField(
            R.string.request_explain_reason,
            R.string.request_reason_hint,
            InputType.TYPE_CLASS_TEXT or InputType.TYPE_TEXT_FLAG_CAP_SENTENCES,
            FIELD_REASON,
        )
        addSectionTitle(R.string.request_required_documents)
        addFileField(R.string.request_document_id, required = true, key = FILE_ID)
        addFileField(R.string.request_document_purchase, required = true, key = FILE_PURCHASE)
        addFileField(R.string.request_document_property, required = true, key = FILE_PROPERTY)
        binding.tvApprovalRoute.setText(R.string.request_route_hr)
    }

    private fun addDateRow(
        startLabel: Int,
        endLabel: Int,
        startKey: String,
        endKey: String,
    ) {
        val row = LinearLayout(requireContext()).apply {
            orientation = LinearLayout.HORIZONTAL
            weightSum = 2f
        }
        row.addView(createDateField(startLabel, startKey), weightedFieldParams())
        row.addView(createDateField(endLabel, endKey), weightedFieldParams(startMargin = 8))
        binding.requestFieldsContainer.addView(row, fieldContainerParams())
    }

    private fun addDateField(labelRes: Int, key: String) {
        binding.requestFieldsContainer.addView(createDateField(labelRes, key), fieldContainerParams())
    }

    private fun createDateField(labelRes: Int, key: String): View {
        val field = createFieldColumn(labelRes)
        val input = TextInputEditText(requireContext()).apply {
            hint = getString(R.string.request_date_hint)
            inputType = InputType.TYPE_NULL
            isFocusable = false
            isClickable = true
            textSize = 13f
            setTextColor(ContextCompat.getColor(requireContext(), R.color.nav_text_active))
            minHeight = dp(48)
            setPadding(dp(12))
        }
        val inputLayout = createInputLayout().apply {
            endIconMode = TextInputLayout.END_ICON_CUSTOM
            setEndIconDrawable(android.R.drawable.ic_menu_my_calendar)
            setEndIconContentDescription(R.string.request_choose_date)
        }
        inputLayout.addView(input)
        inputLayout.setEndIconOnClickListener { showDatePicker(input) }
        input.setOnClickListener { showDatePicker(input) }
        dateInputs[key] = input
        field.addView(inputLayout)
        return field
    }

    private fun showDatePicker(input: TextInputEditText) {
        val today = Calendar.getInstance()
        DatePickerDialog(
            requireContext(),
            { _, year, month, day ->
                val selected = Calendar.getInstance().apply {
                    set(year, month, day)
                }
                input.setText(
                    SimpleDateFormat("dd/MM/yyyy", Locale.forLanguageTag("es-CO"))
                        .format(selected.time),
                )
            },
            today.get(Calendar.YEAR),
            today.get(Calendar.MONTH),
            today.get(Calendar.DAY_OF_MONTH),
        ).show()
    }

    private fun addTextField(labelRes: Int, hintRes: Int, inputType: Int, key: String) {
        binding.requestFieldsContainer.addView(
            createTextField(labelRes, hintRes, inputType, key),
            fieldContainerParams(),
        )
    }

    private fun createTextField(
        labelRes: Int,
        hintRes: Int,
        inputType: Int,
        key: String? = null,
    ): View {
        val field = createFieldColumn(labelRes)
        val input = TextInputEditText(requireContext()).apply {
            hint = getString(hintRes)
            this.inputType = inputType
            textSize = 13f
            setTextColor(ContextCompat.getColor(requireContext(), R.color.nav_text_active))
            minHeight = dp(48)
            setPadding(dp(12))
        }
        if (key != null) textInputs[key] = input
        field.addView(createInputLayout().apply { addView(input) })
        return field
    }

    private fun addDropdownField(
        labelRes: Int,
        options: List<String>,
        initialValue: String,
        key: String,
    ) {
        binding.requestFieldsContainer.addView(
            createDropdownField(labelRes, options, initialValue, key),
            fieldContainerParams(),
        )
    }

    private fun createDropdownField(
        labelRes: Int,
        options: List<String>,
        initialValue: String,
        key: String? = null,
    ): View {
        val field = createFieldColumn(labelRes)
        val input = MaterialAutoCompleteTextView(requireContext()).apply {
            setAdapter(
                ArrayAdapter(
                    requireContext(),
                    android.R.layout.simple_list_item_1,
                    options,
                ),
            )
            setText(initialValue, false)
            inputType = InputType.TYPE_NULL
            isClickable = true
            textSize = 13f
            setTextColor(ContextCompat.getColor(requireContext(), R.color.nav_text_active))
            minHeight = dp(48)
            setPadding(dp(12))
        }
        if (key != null) dropdownInputs[key] = input
        createInputLayout().apply {
            endIconMode = TextInputLayout.END_ICON_DROPDOWN_MENU
            addView(input)
        }.also(field::addView)
        return field
    }

    private fun addFileField(labelRes: Int, required: Boolean, key: String) {
        val field = createFieldColumn(labelRes)
        val fileName = TextView(requireContext()).apply {
            text = getString(R.string.request_no_file_selected)
            textSize = 12f
            maxLines = 1
            ellipsize = android.text.TextUtils.TruncateAt.MIDDLE
            setTextColor(ContextCompat.getColor(requireContext(), R.color.nav_text_inactive))
            gravity = android.view.Gravity.CENTER_VERTICAL
        }
        val chooseButton = MaterialButton(
            requireContext(),
            null,
            com.google.android.material.R.attr.materialButtonOutlinedStyle,
        ).apply {
            text = getString(R.string.request_choose_file)
            textSize = 11f
            isAllCaps = false
            minHeight = dp(34)
            setPadding(dp(8), 0, dp(8), 0)
            setOnClickListener {
                pendingFileSelection = PendingFileSelection(key, fileName)
                documentPicker.launch(arrayOf("*/*"))
            }
        }
        val fileRow = LinearLayout(requireContext()).apply {
            orientation = LinearLayout.HORIZONTAL
            gravity = android.view.Gravity.CENTER_VERTICAL
            setPadding(dp(8), dp(3), dp(8), dp(3))
            background = outlinedBackground()
            addView(chooseButton)
            addView(
                fileName,
                LinearLayout.LayoutParams(0, dp(40), 1f).apply {
                    marginStart = dp(8)
                },
            )
        }
        field.addView(fileRow)
        binding.requestFieldsContainer.addView(field, fieldContainerParams())
    }

    private fun addNotice(textRes: Int, backgroundColor: String, borderColor: String) {
        val notice = TextView(requireContext()).apply {
            text = getString(textRes)
            textSize = 11f
            setTextColor(ContextCompat.getColor(requireContext(), R.color.nav_text_active))
            setPadding(dp(12))
            background = GradientDrawable().apply {
                setColor(Color.parseColor(backgroundColor))
                cornerRadius = dp(8).toFloat()
                setStroke(dp(1), Color.parseColor(borderColor))
            }
        }
        binding.requestFieldsContainer.addView(notice, fieldContainerParams(topMarginDp = 8))
    }

    private fun addSectionTitle(textRes: Int) {
        val title = TextView(requireContext()).apply {
            text = getString(textRes)
            textSize = 12f
            setTypeface(typeface, Typeface.BOLD)
            setTextColor(ContextCompat.getColor(requireContext(), R.color.nav_text_active))
        }
        binding.requestFieldsContainer.addView(title, fieldContainerParams(topMarginDp = 10))
    }

    private fun createFieldColumn(labelRes: Int): LinearLayout {
        val column = LinearLayout(requireContext()).apply {
            orientation = LinearLayout.VERTICAL
        }
        val label = TextView(requireContext()).apply {
            text = getString(labelRes)
            textSize = 11f
            setTypeface(typeface, Typeface.BOLD)
            setTextColor(ContextCompat.getColor(requireContext(), R.color.nav_text_active))
        }
        column.addView(label)
        return column
    }

    private fun createInputLayout() = TextInputLayout(requireContext()).apply {
        setBoxBackgroundMode(TextInputLayout.BOX_BACKGROUND_OUTLINE)
        setBoxCornerRadii(
            dp(10).toFloat(),
            dp(10).toFloat(),
            dp(10).toFloat(),
            dp(10).toFloat(),
        )
        setBoxStrokeColor(ContextCompat.getColor(requireContext(), R.color.footer_divider))
        setHintEnabled(false)
        layoutParams = LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT,
            ViewGroup.LayoutParams.WRAP_CONTENT,
        ).apply {
            topMargin = dp(4)
        }
    }

    private fun outlinedBackground() = GradientDrawable().apply {
        setColor(Color.WHITE)
        cornerRadius = dp(9).toFloat()
        setStroke(dp(1), ContextCompat.getColor(requireContext(), R.color.footer_divider))
    }

    private fun fieldContainerParams(topMarginDp: Int = 8) =
        LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT,
            ViewGroup.LayoutParams.WRAP_CONTENT,
        ).apply {
            topMargin = dp(topMarginDp)
        }

    private fun weightedFieldParams(startMargin: Int = 0) =
        LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f).apply {
            if (startMargin > 0) marginStart = dp(startMargin)
            topMargin = dp(8)
        }

    private fun queryDisplayName(uri: android.net.Uri): String? {
        val cursor = requireContext().contentResolver.query(uri, null, null, null, null)
        cursor?.use {
            val nameColumn = it.getColumnIndex(android.provider.OpenableColumns.DISPLAY_NAME)
            if (nameColumn >= 0 && it.moveToFirst()) {
                return it.getString(nameColumn)
            }
        }
        return null
    }

    private fun dp(value: Int): Int =
        (value * resources.displayMetrics.density).toInt()

    override fun onDestroyView() {
        pendingFileSelection = null
        super.onDestroyView()
        _binding = null
    }

    companion object {
        const val ARG_SELECTED_REQUEST_TYPE = "selectedRequestType"
        private const val FIELD_START_DATE = "start_date"
        private const val FIELD_END_DATE = "end_date"
        private const val FIELD_NOTES = "notes"
        private const val FIELD_HOURS = "hours"
        private const val FIELD_ORIGIN = "origin"
        private const val FIELD_WITHDRAWAL_REASON = "withdrawal_reason"
        private const val FIELD_AMOUNT = "amount"
        private const val FIELD_FUND = "fund"
        private const val FIELD_REASON = "reason"
        private const val FILE_SUPPORT = "support"
        private const val FILE_ID = "identity"
        private const val FILE_PURCHASE = "purchase"
        private const val FILE_PROPERTY = "property"
    }
}

private data class PendingFileSelection(
    val key: String,
    val nameView: TextView,
)
