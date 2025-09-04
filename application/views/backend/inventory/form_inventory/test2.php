<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Input with Autocomplete & Multiplication (5 Fields)</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <style>
        .form-group {
            margin-bottom: 15px;
        }
        .remove-field-btn {
            cursor: pointer;
            color: red;
            margin-top: 10px;
        }
        .autocomplete-suggestion {
            display: flex !important;
            justify-content: space-between;
        }
        .autocomplete-name {
            flex-grow: 1;
        }
        .autocomplete-id {
            width: 80px;
            text-align: right;
            color: gray;
        }
    </style>
</head>
<body>

<div class="container mt-4">
        <h2>test2</h2>
        <div class="row">
                                            <div class="col-12">
                                                <table class="table table-bordered" id="dynamic_field">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align: center; width: 15%;">เลขพัสดุ</th>
                                                            <th style="text-align: center; width: 35%;">รายการ</th>
                                                            <th style="text-align: center; width: 10%;">จำนวน</th>
                                                            <th style="text-align: center; width: 15%;">ราคา</th>
                                                            <th style="text-align: center; width: 15%;">รวม</th>
                                                            <th style="text-align: center; width: 10%;"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="dynamic-inputs-container">
                                                        <tr class="form-group" >
                                                            <td><input type="text" class="form-control autocomplete-input" id="autocomplete_name_0" 
                                                            data-target-id="item_id_0" data-target-code="item_code_0" maxlength="13"></td>
                                                            <td hidden><input type="text" class="form-control" name="addmore[0][name]" id="item_id_0" readonly></td>
                                                            <td><input type="text" class="form-control" name="addmore[0][name]" id="item_code_0" readonly></td>
                                                            <td><input for="input3_0" type="number" class="form-control input3" id="input3_0" data-row-id="0" name="input1[]"></td>
                                                            <td><input for="input4_0" type="text" class="form-control formatted-number input4" id="input4_0" data-row-id="0" name="input2[]"></td>
                                                            <td><input for="result_0" type="text" class="form-control formatted-number result" id="result_0" readonly></td>
                                                            <td><a class="btn btn-success" id="addMoreFieldsBtn">+ รายการ</a></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            let fieldCounter = 1;

            function formatNumber(number) {
                return parseFloat(number).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function calculateResult(rowId) {
                const input3 = parseFloat($(`#input3_${rowId}`).val()) || 0;
                const input4Raw = $(`#input4_${rowId}`).val().replace(/,/g, '');
                const input4 = parseFloat(input4Raw) || 0;
                $(`#result_${rowId}`).val(formatNumber(input3 * input4));
            }

            function initializeAutocomplete(nameInput) {
                $(nameInput).autocomplete({
                    source: "<?php echo base_url('autocomplete/get_suggestions_two_fields'); ?>",
                    minLength: 1,
                    select: function(event, ui) {
                    const idInputId = $(this).data('target-id');
                    const codeInputId = $(this).data('target-code');
                    $('#' + idInputId).val(ui.item.id);
                    $('#' + codeInputId).val(ui.item.code);
                        calculateResult(rowId); // Calculate result after selection
                        console.log("Selected: " + ui.item.label + " (ID: " + ui.item.id + ")");
                    }
                }).autocomplete("instance")._renderItem = function(ul, item) {
                return $("<li>")
                    .append(`<div class="autocomplete-suggestion"><span class="autocomplete-name">${item.label}</span></div>`)
                    .appendTo(ul);
                };
            }

            $('#dynamic-inputs-container').on('focus', '.formatted-number', function() {
                const rawValue = parseFloat($(this).val().replace(/,/g, ''));
                if (!isNaN(rawValue)) {
                    $(this).val(rawValue);
                }
            }).on('blur', '.formatted-number', function() {
                const rawValue = parseFloat($(this).val());
                if (!isNaN(rawValue)) {
                    $(this).val(formatNumber(rawValue));
                } else if ($(this).val() !== '') {
                    $(this).val('0.00');
                }
                const rowId = $(this).data('row-id');
                if ($(this).hasClass('input4')) {
                    calculateResult(rowId);
                }
            });

            $('#dynamic-inputs-container').on('input', '.input3, .input4', function() {
                const rowId = $(this).data('row-id');
                calculateResult(rowId);
            });

            // Initialize autocomplete on the initial input field
            initializeAutocomplete('#autocomplete_name_0');

            $('#addMoreFieldsBtn').on('click', function() {
                const newRowId = fieldCounter;
                const newFieldGroup = `
                   <tr class="form-group" for="autocomplete_name_${fieldCounter}" >
                        <td><input type="text" class="form-control autocomplete-input" id="autocomplete_name_${fieldCounter}" 
                        data-target-id="item_id_${fieldCounter}" data-target-code="item_code_${fieldCounter}" maxlength="13"></td>
                        <td hidden><input type="text" class="form-control" name="addmore[${fieldCounter}][name]" id="item_id_${fieldCounter}" readonly></td>
                        <td><input type="text" class="form-control" name="addmore[${fieldCounter}][name]" id="item_code_${fieldCounter}" readonly></td>
                        <td><input for="input3_${fieldCounter}" type="number" class="form-control input3" id="input3_${fieldCounter}" data-row-id="${fieldCounter}" name="input1[]"></td>
                        <td><input for="input4_${fieldCounter}" type="text" class="form-control formatted-number input4" id="input4_${fieldCounter}" data-row-id="${fieldCounter}" name="input2[]"></td>
                        <td><input for="result_${fieldCounter}" type="text" class="form-control formatted-number result" id="result_${fieldCounter}" readonly></td>
                        <td><a type="button" class="btn btn-danger remove-field-btn">- รายการ</a></td>
                    </tr>
                `;
                $('#dynamic-inputs-container').append(newFieldGroup);
                initializeAutocomplete(`#autocomplete_name_${newRowId}`);
                fieldCounter++;
            });

            $('#dynamic-inputs-container').on('click', '.remove-field-btn', function() {
                $(this).closest('.form-group').remove();
            });

            $('form').on('submit', function() {
                $('.formatted-number').each(function() {
                    const rawValue = parseFloat($(this).val().replace(/,/g, ''));
                    $(this).val(isNaN(rawValue) ? '' : rawValue);
                });
            });
        });
    </script>

</body>
</html>