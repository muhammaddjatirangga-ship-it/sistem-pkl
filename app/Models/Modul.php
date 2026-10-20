<?php

namespace App\Models;

use Database\Factories\ModulFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    /** @use HasFactory<ModulFactory> */
    use HasFactory;

    /**
     * Daftar modul bawaan yang disarankan pada form Bug / Request.
     *
     * @var list<string>
     */
    public const DAFTAR_MODUL = [
        '(Set) Users',
        '(Master) Currency',
        '(Master) Units',
        '(Master) Items',
        '(Master) Suppliers',
        '(Master) Customers',
        '(Master) Subkons',
        'Purchase Order',
        'BOM',
        'Work Order',
        'Item Receiving',
        'Item Outgoing',
        'Stock Opname',
        'Material Request',
        'Production Result',
        'Scrap/Waste',
        '(Subcon) Delivery',
        '(Subcon) Return',
        '(Sales) Order',
        '(Sales) Delivery',
        '(ACC) COA',
        '(ACC) Default Account',
        '(ACC) Fixed Asset',
        '(ACC) Penambahan Fixed Asset',
        '(ACC) Pengurangan Fixed Asset',
        '(ACC) General Ledger',
        '(ACC) Cash/Bank Deposit',
        '(ACC) Cash/Bank Payment',
        '(ACC) Purchase Invoice',
        '(ACC) Purchase Payment',
        '(ACC) Sales Invoice',
        '(ACC) Sales Receipt',
        '(ACC) Financial Statement',
        '(BC) HS Code',
        '(BC) Pelabuhan',
        '(BC) 2.3',
        '(BC) 4.0',
        '(Report) IT Inv',
        '(Report) Stock Balance',
        '(Report) Doc Trace',
        '(Report) Internal Report',
        '(Set) Groups',
        '(Set) Logs',
        '(Set) Format Upload',
        '(BC) 3.0',
        '(BC) 4.1',
        '(BC) 2.5',
        '(BC) 2.6.1',
        'New Module',
        'Forum',
        'Kontrak Subkon',
        'Dashboard',
        'Warehouse Control',
        'Warehouse Stock Control',
        'Purchase Control',
        'Transaksional Control',
        'Ceisa Control',
        'Return Item',
        'Traceability',
        '(BC) 2.6.2',
        'E Monitoring',
        '(BC) 2.7',
        'Packing List Expor',
        'Packing List Local',
        'Byproduct Result',
    ];

    protected $fillable = [
        'nama',
    ];
}
