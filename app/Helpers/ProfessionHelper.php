<?php

namespace App\Helpers;

class ProfessionHelper
{
    public static function getProfessionName(string $pageSlug): string
    {
        return [
            'brokerlisting' => 'Mortgage Professionals',
            'attorneylisting' => 'RealEstate Attorneys',
            'inspectorlisting' => 'Home Inspectors',
            'photographerlisting' => 'Photographers',
            'videographerlisting' => 'Videographers',
            'propertymanagement' => 'Property Management',
            'agentlisting' => 'Insurance Agents',
            'appraiserlisting' => 'Appraisers',
            'alarmlisting' => 'Alarm Companies',
            'appliancelisting' => 'Appliance & Repair',
            'carpetlisting' => 'Carpet Install/Cleaning',
            'drivewaylisting' => 'Driveway Paving/Sealing',
            'electricianlisting' => 'Electrical Contractors',
            'fencelisting' => 'Fencing Companies',
            'garagelisting' => 'Garage Doors',
            'contractorlisting' => 'General Contractors',
            'gutterlisting' => 'Gutter Install/Cleaning',
            'handymenlisting' => 'Handymen',
            'theaterlisting' => 'Home Theater',
            'hvaclisting' => 'HVAC Specialists',
            'landscapinglisting' => 'Landscaping/Tree Service',
            'movinglisting' => 'Moving Companies',
            'paintinglisting' => 'Painting Companies',
            'pestlisting' => 'Pest Control',
            'plumbinglisting' => 'Plumbing Companies',
            'poollisting' => 'Pool Companies',
            'roofinglisting' => 'Roofing Companies',
            'septiclisting' => 'Septic Services',
            'sidinglisting' => 'Siding Companies',
            'tilelisting' => 'Tile Contractors',
            'windowlisting' => 'Window Contractors',
        ][$pageSlug] ?? 'Real Estate Agents';
    }
}
