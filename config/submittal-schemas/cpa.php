<?php

// Canonical schema for cpa (Contractor's Payment Application) submittals.
// Amounts are single KD.Fils decimals (for example 12.012); subtotal,
// retention (10%), certificate total and net payment are derived in
// SubmittalTotalsBuilder.
return [
    'meta' => [
        'type' => 'cpa',
        'label' => 'CPA',
        'prefix' => 'CPA',
        'number_field' => 'cpa_number',
        'has_items' => false,
        'approval_field' => null,
        'action_field' => 'engineer_comments',
        'action_fields' => [
            'engineer_comments',
        ],
        'revisionable' => false,
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'cpa_number' => [
            'label' => [
                'en' => 'CPA No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'cpa_number',
            'storage' => [
                'kind' => 'column',
                'key' => 'number',
            ],
            'validation' => [
                'string',
                'max:50',
            ],
        ],
        'revision' => [
            'label' => [
                'en' => 'Revision',
            ],
            'context' => 'system',
            'input_type' => 'text',
            'required' => false,
            'default' => '00',
            'request_key' => 'revision',
            'storage' => [
                'kind' => 'column',
                'key' => 'revision',
            ],
            'validation' => [
                'string',
                'max:20',
            ],
        ],
        'date' => [
            'label' => [
                'en' => 'Date',
            ],
            'context' => 'entry',
            'input_type' => 'date',
            'required' => true,
            'default' => null,
            'request_key' => 'date',
            'storage' => [
                'kind' => 'column',
                'key' => 'date',
            ],
            'validation' => [
            ],
        ],
        'project_title' => [
            'label' => [
                'en' => 'Project Title',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'project_title',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'project_title',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'engineer' => [
            'label' => [
                'en' => 'Engineer',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'engineer',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'engineer',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'contract_no' => [
            'label' => [
                'en' => 'Contract No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '2401260',
            'request_key' => 'contract_no',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'contract_no',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'contractor' => [
            'label' => [
                'en' => 'Contractor',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'contractor',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'contractor',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'period_ending' => [
            'label' => [
                'en' => 'Period Ending',
            ],
            'context' => 'entry',
            'input_type' => 'date',
            'required' => true,
            'default' => null,
            'request_key' => 'period_ending',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'period_ending',
            ],
            'validation' => [
                'date',
            ],
        ],
        'contract_value' => [
            'label' => [
                'en' => 'Contract Value (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'contract_value',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'contract_value',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'provisional_sums' => [
            'label' => [
                'en' => 'Provisional Sums (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'provisional_sums',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'provisional_sums',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'variation_add' => [
            'label' => [
                'en' => 'Variation Order Add. (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'variation_add',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'variation_add',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'variation_om' => [
            'label' => [
                'en' => 'Variation Order Om. (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'variation_om',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'variation_om',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'present_cont_value' => [
            'label' => [
                'en' => 'Present Cont. Value',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'present_cont_value',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'present_cont_value',
            ],
            'validation' => [
            ],
        ],
        'date_of_contract' => [
            'label' => [
                'en' => 'Date of Contract',
            ],
            'context' => 'entry',
            'input_type' => 'date',
            'required' => false,
            'default' => null,
            'request_key' => 'date_of_contract',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'date_of_contract',
            ],
            'validation' => [
                'date',
            ],
        ],
        'date_of_enterprise' => [
            'label' => [
                'en' => 'Date of Enterprise',
            ],
            'context' => 'entry',
            'input_type' => 'date',
            'required' => false,
            'default' => null,
            'request_key' => 'date_of_enterprise',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'date_of_enterprise',
            ],
            'validation' => [
                'date',
            ],
        ],
        'contract_period' => [
            'label' => [
                'en' => 'Contract Period',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'contract_period',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'contract_period',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'extension_of_time' => [
            'label' => [
                'en' => 'Extension of Time',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'extension_of_time',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'extension_of_time',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'completion_date' => [
            'label' => [
                'en' => 'Completion Date',
            ],
            'context' => 'entry',
            'input_type' => 'date',
            'required' => false,
            'default' => null,
            'request_key' => 'completion_date',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'completion_date',
            ],
            'validation' => [
                'date',
            ],
        ],
        'works_original' => [
            'label' => [
                'en' => 'Value of Works on Original Contract (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'works_original',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'works_original',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'works_provisional' => [
            'label' => [
                'en' => 'Value of Works on Provisional Sums (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'works_provisional',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'works_provisional',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'works_variation' => [
            'label' => [
                'en' => 'Value of Works on Variation Orders (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'works_variation',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'works_variation',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'material_on_site' => [
            'label' => [
                'en' => 'Material on Site (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'material_on_site',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'material_on_site',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'sub_total' => [
            'label' => [
                'en' => 'Sub Total (KD.Fils)',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'sub_total',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'sub_total',
            ],
            'validation' => [
            ],
        ],
        'retention' => [
            'label' => [
                'en' => 'Less Retention (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'retention',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'retention',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'retention_computed' => [
            'label' => [
                'en' => 'Retention 10% (KD.Fils)',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'retention_computed',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'retention_computed',
            ],
            'validation' => [
            ],
        ],
        'original_advance' => [
            'label' => [
                'en' => 'Add Original Advance Payment (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'original_advance',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'original_advance',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'advance_repayment' => [
            'label' => [
                'en' => 'Less Advance Repayment (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'advance_repayment',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'advance_repayment',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'balance_repaid' => [
            'label' => [
                'en' => 'Add Balance to be Repaid (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'balance_repaid',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'balance_repaid',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'bank_guarantee_release' => [
            'label' => [
                'en' => 'Add Release Against Bank Guarantee (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'bank_guarantee_release',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'bank_guarantee_release',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'bank_guarantee_no' => [
            'label' => [
                'en' => 'Bank Guarantee No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'bank_guarantee_no',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'bank_guarantee_no',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'additions_omissions' => [
            'label' => [
                'en' => 'Additions/Omissions as per Attached List (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'additions_omissions',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'additions_omissions',
            ],
            'validation' => [
                'numeric',
            ],
        ],
        'certificate_total' => [
            'label' => [
                'en' => 'Total Amount of Payment Certificate (KD.Fils)',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'certificate_total',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'certificate_total',
            ],
            'validation' => [
            ],
        ],
        'certificate_no_prev' => [
            'label' => [
                'en' => 'Previous Payment Certificate No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'certificate_no_prev',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'certificate_no_prev',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'previous_paid' => [
            'label' => [
                'en' => 'Less Previous Amount Paid (KD.Fils)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'previous_paid',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'previous_paid',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'net_payment' => [
            'label' => [
                'en' => 'Net Payment Against this Certificate (KD.Fils)',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'net_payment',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'net_payment',
            ],
            'validation' => [
            ],
        ],
        'amount_in_words' => [
            'label' => [
                'en' => 'Amount in Words',
            ],
            'context' => 'entry',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'amount_in_words',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'amount_in_words',
            ],
            'validation' => [
                'string',
            ],
        ],
        'engineer_comments' => [
            'label' => [
                'en' => 'Engineer\'s Representative\'s Comments',
            ],
            'context' => 'action',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'engineer_comments',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'engineer_comments',
            ],
            'validation' => [
                'string',
            ],
        ],
        'creator.name' => [
            'label' => [
                'en' => 'Contractor\'s PM Name',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'creator.name',
            'storage' => [
                'kind' => 'none',
            ],
            'validation' => [
            ],
        ],
        'actioner.name' => [
            'label' => [
                'en' => 'Engineer\'s Representative (Action) Name',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'actioner.name',
            'storage' => [
                'kind' => 'none',
            ],
            'validation' => [
            ],
        ],
        'actioned_at' => [
            'label' => [
                'en' => 'Engineer\'s Representative (Action) Date',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'actioned_at',
            'storage' => [
                'kind' => 'none',
            ],
            'validation' => [
            ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/CPA-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 132.7,
                'y' => 135.3,
                'w' => 158.0,
                'h' => 15.2,
            ],
            'contract_no' => [
                'x' => 375.1,
                'y' => 135.3,
                'w' => 161.6,
                'h' => 15.2,
            ],
            'engineer' => [
                'x' => 132.7,
                'y' => 157.3,
                'w' => 158.0,
                'h' => 15.2,
            ],
            'cpa_number' => [
                'x' => 375.1,
                'y' => 157.3,
                'w' => 161.6,
                'h' => 15.2,
            ],
            'contractor' => [
                'x' => 132.7,
                'y' => 177.8,
                'w' => 158.0,
                'h' => 15.2,
            ],
            'date' => [
                'x' => 375.1,
                'y' => 177.8,
                'w' => 161.6,
                'h' => 15.2,
            ],
            'contract_value' => [
                'x' => 132.7,
                'y' => 203.0,
                'w' => 158.0,
                'h' => 15.8,
            ],
            'date_of_contract' => [
                'x' => 375.1,
                'y' => 203.0,
                'w' => 161.6,
                'h' => 15.8,
            ],
            'provisional_sums' => [
                'x' => 132.7,
                'y' => 218.8,
                'w' => 158.0,
                'h' => 15.8,
            ],
            'date_of_enterprise' => [
                'x' => 375.1,
                'y' => 218.8,
                'w' => 161.6,
                'h' => 15.8,
            ],
            'variation_add' => [
                'x' => 132.7,
                'y' => 234.7,
                'w' => 158.0,
                'h' => 15.8,
            ],
            'contract_period' => [
                'x' => 375.1,
                'y' => 234.7,
                'w' => 161.6,
                'h' => 15.8,
            ],
            'variation_om' => [
                'x' => 132.7,
                'y' => 250.5,
                'w' => 158.0,
                'h' => 15.8,
            ],
            'extension_of_time' => [
                'x' => 375.1,
                'y' => 250.5,
                'w' => 161.6,
                'h' => 15.8,
            ],
            'present_cont_value' => [
                'x' => 132.7,
                'y' => 266.3,
                'w' => 158.0,
                'h' => 15.8,
            ],
            'completion_date' => [
                'x' => 375.1,
                'y' => 266.3,
                'w' => 161.6,
                'h' => 15.8,
            ],
            'period_ending' => [
                'x' => 172.0,
                'y' => 305.5,
                'w' => 114.7,
                'h' => 14.0,
                'valign' => 'T',
            ],
            'works_original' => [
                'x' => 290.7,
                'y' => 318.9,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'works_provisional' => [
                'x' => 290.7,
                'y' => 334.7,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'works_variation' => [
                'x' => 290.7,
                'y' => 350.6,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'material_on_site' => [
                'x' => 290.7,
                'y' => 366.4,
                'w' => 246.0,
                'h' => 15.9,
            ],
            'sub_total' => [
                'x' => 290.7,
                'y' => 387.3,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'retention' => [
                'x' => 290.7,
                'y' => 403.1,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'original_advance' => [
                'x' => 290.7,
                'y' => 424.0,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'advance_repayment' => [
                'x' => 290.7,
                'y' => 439.8,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'balance_repaid' => [
                'x' => 290.7,
                'y' => 455.6,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'bank_guarantee_release' => [
                'x' => 290.7,
                'y' => 476.5,
                'w' => 246.0,
                'h' => 15.9,
            ],
            'bank_guarantee_no' => [
                'x' => 200.9,
                'y' => 479.6,
                'w' => 89.8,
                'h' => 12.0,
            ],
            'additions_omissions' => [
                'x' => 290.7,
                'y' => 492.4,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'certificate_total' => [
                'x' => 290.7,
                'y' => 508.2,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'certificate_no_prev' => [
                'x' => 248.2,
                'y' => 527.1,
                'w' => 42.5,
                'h' => 12.0,
            ],
            'previous_paid' => [
                'x' => 290.7,
                'y' => 524.0,
                'w' => 246.0,
                'h' => 15.8,
            ],
            'net_payment' => [
                'x' => 290.7,
                'y' => 544.9,
                'w' => 246.0,
                'h' => 15.9,
            ],
            'amount_in_words' => [
                'x' => 38.0,
                'y' => 571.8,
                'w' => 498.0,
                'h' => 15.6,
                'valign' => 'T',
            ],
            'engineer_comments' => [
                'x' => 38.0,
                'y' => 707.0,
                'w' => 498.0,
                'h' => 30.0,
                'valign' => 'T',
            ],
            'creator_name' => [
                'x' => 133.6,
                'y' => 602.0,
                'w' => 160.0,
                'h' => 14.0,
            ],
            'creator_date' => [
                'x' => 383.0,
                'y' => 602.0,
                'w' => 72.0,
                'h' => 14.0,
            ],
            'actioner_name' => [
                'x' => 133.6,
                'y' => 668.0,
                'w' => 160.0,
                'h' => 14.0,
            ],
            'actioner_date' => [
                'x' => 383.0,
                'y' => 668.0,
                'w' => 72.0,
                'h' => 14.0,
            ],
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'contract_no' => 'contract_no',
            'engineer' => 'engineer',
            'contractor' => 'contractor',
            'cpa_number' => 'cpa_number',
            'date' => [
                'date',
                'd-m-Y',
            ],
            'contract_value' => 'contract_value',
            'provisional_sums' => 'provisional_sums',
            'variation_add' => 'variation_add',
            'variation_om' => 'variation_om',
            'present_cont_value' => 'present_cont_value',
            'date_of_contract' => [
                'date_of_contract',
                'd/m/Y',
            ],
            'date_of_enterprise' => [
                'date_of_enterprise',
                'd/m/Y',
            ],
            'contract_period' => 'contract_period',
            'extension_of_time' => 'extension_of_time',
            'completion_date' => [
                'completion_date',
                'd/m/Y',
            ],
            'period_ending' => [
                'period_ending',
                'd F Y',
            ],
            'works_original' => 'works_original',
            'works_provisional' => 'works_provisional',
            'works_variation' => 'works_variation',
            'material_on_site' => 'material_on_site',
            'sub_total' => 'sub_total',
            'retention' => 'retention',
            'original_advance' => 'original_advance',
            'advance_repayment' => 'advance_repayment',
            'balance_repaid' => 'balance_repaid',
            'bank_guarantee_release' => 'bank_guarantee_release',
            'additions_omissions' => 'additions_omissions',
            'certificate_total' => 'certificate_total',
            'previous_paid' => 'previous_paid',
            'net_payment' => 'net_payment',
            'amount_in_words' => 'amount_in_words',
            'bank_guarantee_no' => 'bank_guarantee_no',
            'certificate_no_prev' => 'certificate_no_prev',
            'engineer_comments' => 'engineer_comments',
            'creator_name' => 'creator.name',
            'creator_date' => [
                'date',
                'd/m/Y',
            ],
            'actioner_name' => 'actioner.name',
            'actioner_date' => [
                'actioned_at',
                'd/m/Y',
            ],
            'retention_computed' => 'retention_computed',
        ],
        'centered' => [
            'cpa_number',
            'date',
            'date_of_contract',
            'date_of_enterprise',
            'completion_date',
            'creator_date',
            'actioner_date',
        ],
        'small_font' => [
            'project_title',
            'amount_in_words',
            'engineer_comments',
            'creator_date',
            'actioner_date',
        ],
        'shrink' => [
            'cpa_number',
            'project_title',
            'contract_no',
        ],
        'small_font_size' => 8,
        'font_size' => 9,
        'right_align' => [
            'present_cont_value',
            'works_original',
            'works_provisional',
            'works_variation',
            'material_on_site',
            'sub_total',
            'retention',
            'original_advance',
            'advance_repayment',
            'balance_repaid',
            'bank_guarantee_release',
            'additions_omissions',
            'certificate_total',
            'previous_paid',
            'net_payment',
        ],
        'money_fields' => [
            'present_cont_value',
            'works_original',
            'works_provisional',
            'works_variation',
            'material_on_site',
            'sub_total',
            'retention',
            'retention_computed',
            'original_advance',
            'advance_repayment',
            'balance_repaid',
            'bank_guarantee_release',
            'additions_omissions',
            'certificate_total',
            'previous_paid',
            'net_payment',
        ],
        'comments_attribute' => null,
        'totals' => [
            'present_cont_value' => [
                'op' => 'contract_value',
                'fields' => [
                    'contract_value',
                    'provisional_sums',
                    'variation_add',
                    'variation_om',
                ],
                'signs' => [
                    1,
                    1,
                    1,
                    -1,
                ],
            ],
            'sub_total' => [
                'op' => 'sum',
                'fields' => [
                    'works_original',
                    'works_provisional',
                    'works_variation',
                    'material_on_site',
                ],
            ],
            'retention_computed' => [
                'op' => 'percent_of',
                'percent' => 10,
                'of' => 'sub_total',
            ],
            'certificate_total' => [
                'op' => 'certificate_total',
            ],
            'net_payment' => [
                'op' => 'subtract',
                'from' => 'certificate_total',
                'minus' => 'previous_paid',
            ],
        ],
        'marks' => [
        ],
        'images' => [

            [
                'attribute' => 'creator.signature_path',
                'disk' => 'public',
                'x' => 210.0,
                'y' => 596.0,
                'w' => 90.0,
                'h' => 20.0,
            ],

            [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 210.0,
                'y' => 657.5,
                'w' => 90.0,
                'h' => 20.0,
            ],
        ],
        'rows' => [
        ],
    ],
];
