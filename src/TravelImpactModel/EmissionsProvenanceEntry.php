<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\TravelImpactModel;

class EmissionsProvenanceEntry extends \Google\Model
{
  /**
   * Strategy unspecified.
   */
  public const CARGO_MASS_FRACTION_T100_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * Data by carrier, route, and aircraft class.
   */
  public const CARGO_MASS_FRACTION_T100_STRATEGY_CARRIER_ROUTE_AIRCRAFT_CLASS = 'CARRIER_ROUTE_AIRCRAFT_CLASS';
  /**
   * Data by route and aircraft class.
   */
  public const CARGO_MASS_FRACTION_T100_STRATEGY_ROUTE_AIRCRAFT_CLASS = 'ROUTE_AIRCRAFT_CLASS';
  /**
   * Data by distance band and aircraft class.
   */
  public const CARGO_MASS_FRACTION_T100_STRATEGY_DISTANCE_AIRCRAFT_CLASS = 'DISTANCE_AIRCRAFT_CLASS';
  /**
   * Historical data matching carrier, route, year, month, and aircraft class.
   */
  public const CARGO_MASS_FRACTION_T100_STRATEGY_ACTUAL_CARRIER_ROUTE_YEAR_MONTH_AIRCRAFT_CLASS = 'ACTUAL_CARRIER_ROUTE_YEAR_MONTH_AIRCRAFT_CLASS';
  /**
   * Data category unspecified.
   */
  public const DATA_CATEGORY_DATA_CATEGORY_UNSPECIFIED = 'DATA_CATEGORY_UNSPECIFIED';
  /**
   * Primary data, as defined in ISO 14083.
   */
  public const DATA_CATEGORY_PRIMARY = 'PRIMARY';
  /**
   * Modeled data, as defined in ISO 14083.
   */
  public const DATA_CATEGORY_MODELED = 'MODELED';
  /**
   * Default value data, as defined in ISO 14083.
   */
  public const DATA_CATEGORY_DEFAULT = 'DEFAULT';
  /**
   * Strategy unspecified.
   */
  public const DISTANCE_ADJUSTMENT_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * Distance adjustment factor determined by origin and destination airport
   * pair.
   */
  public const DISTANCE_ADJUSTMENT_STRATEGY_ORIGIN_DESTINATION = 'ORIGIN_DESTINATION';
  /**
   * Distance adjustment factor determined by origin and destination country
   * pair.
   */
  public const DISTANCE_ADJUSTMENT_STRATEGY_COUNTRY_PAIR = 'COUNTRY_PAIR';
  /**
   * The distance adjustment factor is based on the default value because we did
   * not find an airport- or country-specific adjustment factor.
   */
  public const DISTANCE_ADJUSTMENT_STRATEGY_DEFAULT = 'DEFAULT';
  /**
   * Strategy unspecified.
   */
  public const FUEL_BURN_CORRECTION_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * The fuel burn correction factor is based on the origin and destination
   * airport pair and year.
   */
  public const FUEL_BURN_CORRECTION_STRATEGY_ORIGIN_DESTINATION_YEAR = 'ORIGIN_DESTINATION_YEAR';
  /**
   * The fuel burn correction factor is based on the country pair and year.
   */
  public const FUEL_BURN_CORRECTION_STRATEGY_COUNTRY_PAIR_YEAR = 'COUNTRY_PAIR_YEAR';
  /**
   * The fuel burn correction factor is based on the year.
   */
  public const FUEL_BURN_CORRECTION_STRATEGY_GLOBAL_YEAR = 'GLOBAL_YEAR';
  /**
   * Applies a default correction factor of `1.0` with a `17` nautical mile
   * deduction to the flight distance when the flight distance is under 50
   * nautical miles and no airport pair and year correction factor is found.
   */
  public const FUEL_BURN_CORRECTION_STRATEGY_ULTRA_SHORT_HAUL_DEFAULT = 'ULTRA_SHORT_HAUL_DEFAULT';
  /**
   * Strategy unspecified.
   */
  public const FUEL_BURN_EEA_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * A static correction factor was applied.
   */
  public const FUEL_BURN_EEA_STRATEGY_AIRCRAFT_MAPPING_FALLBACK_WITH_CORRECTION_FACTOR = 'AIRCRAFT_MAPPING_FALLBACK_WITH_CORRECTION_FACTOR';
  /**
   * Exact aircraft mapping was used.
   */
  public const FUEL_BURN_EEA_STRATEGY_AIRCRAFT_MAPPING_EXACT = 'AIRCRAFT_MAPPING_EXACT';
  /**
   * Fallback aircraft mapping was used.
   */
  public const FUEL_BURN_EEA_STRATEGY_AIRCRAFT_MAPPING_FALLBACK = 'AIRCRAFT_MAPPING_FALLBACK';
  /**
   * Strategy unspecified.
   */
  public const LOAD_FACTORS_CH_AVIATION_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * Data by carrier and month of travel.
   */
  public const LOAD_FACTORS_CH_AVIATION_STRATEGY_CARRIER_MONTH = 'CARRIER_MONTH';
  /**
   * Historical data matching carrier, year, and month.
   */
  public const LOAD_FACTORS_CH_AVIATION_STRATEGY_ACTUAL_CARRIER_YEAR_MONTH = 'ACTUAL_CARRIER_YEAR_MONTH';
  /**
   * Data by carrier and quarter (Q1, Q2, Q3, Q4) of travel.
   */
  public const LOAD_FACTORS_CH_AVIATION_STRATEGY_CARRIER_QUARTER = 'CARRIER_QUARTER';
  /**
   * Strategy unspecified.
   */
  public const LOAD_FACTORS_T100_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * Data by carrier, route, and month of travel.
   */
  public const LOAD_FACTORS_T100_STRATEGY_CARRIER_ROUTE_MONTH = 'CARRIER_ROUTE_MONTH';
  /**
   * Data by carrier and month of travel.
   */
  public const LOAD_FACTORS_T100_STRATEGY_CARRIER_MONTH = 'CARRIER_MONTH';
  /**
   * Historical data matching carrier, route, year, and month.
   */
  public const LOAD_FACTORS_T100_STRATEGY_ACTUAL_CARRIER_ROUTE_YEAR_MONTH = 'ACTUAL_CARRIER_ROUTE_YEAR_MONTH';
  /**
   * Unspecified provenance entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_EMISSIONS_PROVENANCE_ENTRY_TYPE_UNSPECIFIED = 'EMISSIONS_PROVENANCE_ENTRY_TYPE_UNSPECIFIED';
  /**
   * Fuel burn entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_FUEL_BURN = 'FUEL_BURN';
  /**
   * Load factors entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_LOAD_FACTORS = 'LOAD_FACTORS';
  /**
   * Cargo mass fraction entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_CARGO_MASS_FRACTION = 'CARGO_MASS_FRACTION';
  /**
   * Seating configuration entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_SEATING_CONFIG = 'SEATING_CONFIG';
  /**
   * Seat area ratios entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_SEAT_AREA_RATIOS = 'SEAT_AREA_RATIOS';
  /**
   * Distance adjustment entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_DISTANCE_ADJUSTMENT = 'DISTANCE_ADJUSTMENT';
  /**
   * Fuel burn correction entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_FUEL_BURN_CORRECTION = 'FUEL_BURN_CORRECTION';
  /**
   * Short-lived climate pollutant (SLCP) NOx entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_SHORT_LIVED_CLIMATE_POLLUTANT_NOX = 'SHORT_LIVED_CLIMATE_POLLUTANT_NOX';
  /**
   * Short-lived climate pollutant (SLCP) SOx entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_SHORT_LIVED_CLIMATE_POLLUTANT_SOX = 'SHORT_LIVED_CLIMATE_POLLUTANT_SOX';
  /**
   * Short-lived climate pollutant (SLCP) H2O entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_SHORT_LIVED_CLIMATE_POLLUTANT_H2O = 'SHORT_LIVED_CLIMATE_POLLUTANT_H2O';
  /**
   * Short-lived climate pollutant (SLCP) nvPM entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_SHORT_LIVED_CLIMATE_POLLUTANT_NVPM = 'SHORT_LIVED_CLIMATE_POLLUTANT_NVPM';
  /**
   * SAF mandate entry type.
   */
  public const PROVENANCE_ENTRY_TYPE_SUSTAINABLE_AVIATION_FUEL = 'SUSTAINABLE_AVIATION_FUEL';
  /**
   * Strategy unspecified.
   */
  public const SEAT_AREA_RATIO_IATA_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * Seat area ratios for narrow body aircraft were used.
   */
  public const SEAT_AREA_RATIO_IATA_STRATEGY_NARROW_AIRCRAFT_BODY = 'NARROW_AIRCRAFT_BODY';
  /**
   * Seat area ratios for wide body aircraft were used.
   */
  public const SEAT_AREA_RATIO_IATA_STRATEGY_WIDE_AIRCRAFT_BODY = 'WIDE_AIRCRAFT_BODY';
  /**
   * Strategy unspecified.
   */
  public const SHORT_LIVED_CLIMATE_POLLUTANT_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * A static correction factor was applied.
   */
  public const SHORT_LIVED_CLIMATE_POLLUTANT_STRATEGY_AIRCRAFT_MAPPING_FALLBACK_WITH_CORRECTION_FACTOR = 'AIRCRAFT_MAPPING_FALLBACK_WITH_CORRECTION_FACTOR';
  /**
   * Exact aircraft mapping was used.
   */
  public const SHORT_LIVED_CLIMATE_POLLUTANT_STRATEGY_AIRCRAFT_MAPPING_EXACT = 'AIRCRAFT_MAPPING_EXACT';
  /**
   * Fallback aircraft mapping was used.
   */
  public const SHORT_LIVED_CLIMATE_POLLUTANT_STRATEGY_AIRCRAFT_MAPPING_FALLBACK = 'AIRCRAFT_MAPPING_FALLBACK';
  /**
   * Data source unspecified.
   */
  public const SOURCE_DATA_SOURCE_UNSPECIFIED = 'DATA_SOURCE_UNSPECIFIED';
  /**
   * Data provided by the European Environment Agency (EEA).
   */
  public const SOURCE_EEA = 'EEA';
  /**
   * Data from the T-100 dataset, provided by the US Bureau of Transportation
   * Statistics.
   */
  public const SOURCE_T100 = 'T100';
  /**
   * Data provided by ch-aviation.
   */
  public const SOURCE_CH_AVIATION = 'CH_AVIATION';
  /**
   * Data provided by the Official Aviation Guide (OAG).
   */
  public const SOURCE_OAG = 'OAG';
  /**
   * Data provided by the operating carrier.
   */
  public const SOURCE_OPERATING_CARRIER = 'OPERATING_CARRIER';
  /**
   * Typical data based on the aircraft model.
   */
  public const SOURCE_AIRCRAFT_MODEL_TYPICAL = 'AIRCRAFT_MODEL_TYPICAL';
  /**
   * A global default value, used when no other data source is available.
   */
  public const SOURCE_GLOBAL_DEFAULT = 'GLOBAL_DEFAULT';
  /**
   * Data provided by the International Air Transport Association (IATA).
   */
  public const SOURCE_IATA = 'IATA';
  /**
   * Data provided by Imperial College London.
   */
  public const SOURCE_ICL = 'ICL';
  /**
   * Data provided by the International Council on Clean Transportation.
   */
  public const SOURCE_ICCT = 'ICCT';
  /**
   * Data provided by the European Union Aviation Safety Agency (EASA).
   */
  public const SOURCE_EASA = 'EASA';
  /**
   * Data provided by the UK Department for Transport.
   */
  public const SOURCE_UK_DEPARTMENT_FOR_TRANSPORT = 'UK_DEPARTMENT_FOR_TRANSPORT';
  /**
   * Strategy unspecified.
   */
  public const SUSTAINABLE_AVIATION_FUEL_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  /**
   * ReFuelEU Aviation SAF mandate.
   */
  public const SUSTAINABLE_AVIATION_FUEL_STRATEGY_EU_SAF_MANDATE = 'EU_SAF_MANDATE';
  /**
   * United Kingdom SAF mandate.
   */
  public const SUSTAINABLE_AVIATION_FUEL_STRATEGY_UK_SAF_MANDATE = 'UK_SAF_MANDATE';
  /**
   * Output only. The cargo mass fraction value. If not set, the cargo mass
   * fraction value is not available.
   *
   * @var 
   */
  public $cargoMassFractionData;
  /**
   * Output only. Strategy for T100 cargo mass fraction.
   *
   * @var string
   */
  public $cargoMassFractionT100Strategy;
  /**
   * Output only. Data category of the data source.
   *
   * @var string
   */
  public $dataCategory;
  /**
   * Output only. Strategy for distance adjustment.
   *
   * @var string
   */
  public $distanceAdjustmentStrategy;
  /**
   * Output only. The estimated distance flown in CCD flight phase in kilometers
   * value calculated using the distance adjustment factor (DAF). If not set,
   * the estimated flight distance value is not available.
   *
   * @var int
   */
  public $estimatedFlightDistanceKm;
  /**
   * Output only. The fuel burn correction factor data. If not set, the fuel
   * burn correction factor value is not available.
   *
   * @var 
   */
  public $fuelBurnCorrectionFactorData;
  /**
   * Output only. Strategy for fuel burn correction.
   *
   * @var string
   */
  public $fuelBurnCorrectionStrategy;
  /**
   * Output only. Strategy for EEA fuel burn.
   *
   * @var string
   */
  public $fuelBurnEeaStrategy;
  /**
   * Output only. Strategy for CH Aviation load factors.
   *
   * @var string
   */
  public $loadFactorsChAviationStrategy;
  /**
   * Output only. The load factors data value. If not set, the load factors
   * value is not available.
   *
   * @var 
   */
  public $loadFactorsData;
  /**
   * Output only. Strategy for T100 load factors.
   *
   * @var string
   */
  public $loadFactorsT100Strategy;
  /**
   * Output only. The type of the provenance entry. Acts as the "key"
   * identifying the contributing factor; the remaining fields in this message
   * describe it and may or may not be populated.
   *
   * @var string
   */
  public $provenanceEntryType;
  /**
   * Output only. Strategy for IATA seat area ratios.
   *
   * @var string
   */
  public $seatAreaRatioIataStrategy;
  /**
   * Output only. Strategy for short-lived climate pollutants.
   *
   * @var string
   */
  public $shortLivedClimatePollutantStrategy;
  /**
   * Output only. The source of the data.
   *
   * @var string
   */
  public $source;
  /**
   * Output only. The version of the source data. For example, "2025/04".
   *
   * @var string
   */
  public $sourceVersion;
  /**
   * Output only. Strategy for SAF mandates.
   *
   * @var string
   */
  public $sustainableAviationFuelStrategy;

  public function setCargoMassFractionData($cargoMassFractionData)
  {
    $this->cargoMassFractionData = $cargoMassFractionData;
  }
  public function getCargoMassFractionData()
  {
    return $this->cargoMassFractionData;
  }
  /**
   * Output only. Strategy for T100 cargo mass fraction.
   *
   * Accepted values: STRATEGY_UNSPECIFIED, CARRIER_ROUTE_AIRCRAFT_CLASS,
   * ROUTE_AIRCRAFT_CLASS, DISTANCE_AIRCRAFT_CLASS,
   * ACTUAL_CARRIER_ROUTE_YEAR_MONTH_AIRCRAFT_CLASS
   *
   * @param self::CARGO_MASS_FRACTION_T100_STRATEGY_* $cargoMassFractionT100Strategy
   */
  public function setCargoMassFractionT100Strategy($cargoMassFractionT100Strategy)
  {
    $this->cargoMassFractionT100Strategy = $cargoMassFractionT100Strategy;
  }
  /**
   * @return self::CARGO_MASS_FRACTION_T100_STRATEGY_*
   */
  public function getCargoMassFractionT100Strategy()
  {
    return $this->cargoMassFractionT100Strategy;
  }
  /**
   * Output only. Data category of the data source.
   *
   * Accepted values: DATA_CATEGORY_UNSPECIFIED, PRIMARY, MODELED, DEFAULT
   *
   * @param self::DATA_CATEGORY_* $dataCategory
   */
  public function setDataCategory($dataCategory)
  {
    $this->dataCategory = $dataCategory;
  }
  /**
   * @return self::DATA_CATEGORY_*
   */
  public function getDataCategory()
  {
    return $this->dataCategory;
  }
  /**
   * Output only. Strategy for distance adjustment.
   *
   * Accepted values: STRATEGY_UNSPECIFIED, ORIGIN_DESTINATION, COUNTRY_PAIR,
   * DEFAULT
   *
   * @param self::DISTANCE_ADJUSTMENT_STRATEGY_* $distanceAdjustmentStrategy
   */
  public function setDistanceAdjustmentStrategy($distanceAdjustmentStrategy)
  {
    $this->distanceAdjustmentStrategy = $distanceAdjustmentStrategy;
  }
  /**
   * @return self::DISTANCE_ADJUSTMENT_STRATEGY_*
   */
  public function getDistanceAdjustmentStrategy()
  {
    return $this->distanceAdjustmentStrategy;
  }
  /**
   * Output only. The estimated distance flown in CCD flight phase in kilometers
   * value calculated using the distance adjustment factor (DAF). If not set,
   * the estimated flight distance value is not available.
   *
   * @param int $estimatedFlightDistanceKm
   */
  public function setEstimatedFlightDistanceKm($estimatedFlightDistanceKm)
  {
    $this->estimatedFlightDistanceKm = $estimatedFlightDistanceKm;
  }
  /**
   * @return int
   */
  public function getEstimatedFlightDistanceKm()
  {
    return $this->estimatedFlightDistanceKm;
  }
  public function setFuelBurnCorrectionFactorData($fuelBurnCorrectionFactorData)
  {
    $this->fuelBurnCorrectionFactorData = $fuelBurnCorrectionFactorData;
  }
  public function getFuelBurnCorrectionFactorData()
  {
    return $this->fuelBurnCorrectionFactorData;
  }
  /**
   * Output only. Strategy for fuel burn correction.
   *
   * Accepted values: STRATEGY_UNSPECIFIED, ORIGIN_DESTINATION_YEAR,
   * COUNTRY_PAIR_YEAR, GLOBAL_YEAR, ULTRA_SHORT_HAUL_DEFAULT
   *
   * @param self::FUEL_BURN_CORRECTION_STRATEGY_* $fuelBurnCorrectionStrategy
   */
  public function setFuelBurnCorrectionStrategy($fuelBurnCorrectionStrategy)
  {
    $this->fuelBurnCorrectionStrategy = $fuelBurnCorrectionStrategy;
  }
  /**
   * @return self::FUEL_BURN_CORRECTION_STRATEGY_*
   */
  public function getFuelBurnCorrectionStrategy()
  {
    return $this->fuelBurnCorrectionStrategy;
  }
  /**
   * Output only. Strategy for EEA fuel burn.
   *
   * Accepted values: STRATEGY_UNSPECIFIED,
   * AIRCRAFT_MAPPING_FALLBACK_WITH_CORRECTION_FACTOR, AIRCRAFT_MAPPING_EXACT,
   * AIRCRAFT_MAPPING_FALLBACK
   *
   * @param self::FUEL_BURN_EEA_STRATEGY_* $fuelBurnEeaStrategy
   */
  public function setFuelBurnEeaStrategy($fuelBurnEeaStrategy)
  {
    $this->fuelBurnEeaStrategy = $fuelBurnEeaStrategy;
  }
  /**
   * @return self::FUEL_BURN_EEA_STRATEGY_*
   */
  public function getFuelBurnEeaStrategy()
  {
    return $this->fuelBurnEeaStrategy;
  }
  /**
   * Output only. Strategy for CH Aviation load factors.
   *
   * Accepted values: STRATEGY_UNSPECIFIED, CARRIER_MONTH,
   * ACTUAL_CARRIER_YEAR_MONTH, CARRIER_QUARTER
   *
   * @param self::LOAD_FACTORS_CH_AVIATION_STRATEGY_* $loadFactorsChAviationStrategy
   */
  public function setLoadFactorsChAviationStrategy($loadFactorsChAviationStrategy)
  {
    $this->loadFactorsChAviationStrategy = $loadFactorsChAviationStrategy;
  }
  /**
   * @return self::LOAD_FACTORS_CH_AVIATION_STRATEGY_*
   */
  public function getLoadFactorsChAviationStrategy()
  {
    return $this->loadFactorsChAviationStrategy;
  }
  public function setLoadFactorsData($loadFactorsData)
  {
    $this->loadFactorsData = $loadFactorsData;
  }
  public function getLoadFactorsData()
  {
    return $this->loadFactorsData;
  }
  /**
   * Output only. Strategy for T100 load factors.
   *
   * Accepted values: STRATEGY_UNSPECIFIED, CARRIER_ROUTE_MONTH, CARRIER_MONTH,
   * ACTUAL_CARRIER_ROUTE_YEAR_MONTH
   *
   * @param self::LOAD_FACTORS_T100_STRATEGY_* $loadFactorsT100Strategy
   */
  public function setLoadFactorsT100Strategy($loadFactorsT100Strategy)
  {
    $this->loadFactorsT100Strategy = $loadFactorsT100Strategy;
  }
  /**
   * @return self::LOAD_FACTORS_T100_STRATEGY_*
   */
  public function getLoadFactorsT100Strategy()
  {
    return $this->loadFactorsT100Strategy;
  }
  /**
   * Output only. The type of the provenance entry. Acts as the "key"
   * identifying the contributing factor; the remaining fields in this message
   * describe it and may or may not be populated.
   *
   * Accepted values: EMISSIONS_PROVENANCE_ENTRY_TYPE_UNSPECIFIED, FUEL_BURN,
   * LOAD_FACTORS, CARGO_MASS_FRACTION, SEATING_CONFIG, SEAT_AREA_RATIOS,
   * DISTANCE_ADJUSTMENT, FUEL_BURN_CORRECTION,
   * SHORT_LIVED_CLIMATE_POLLUTANT_NOX, SHORT_LIVED_CLIMATE_POLLUTANT_SOX,
   * SHORT_LIVED_CLIMATE_POLLUTANT_H2O, SHORT_LIVED_CLIMATE_POLLUTANT_NVPM,
   * SUSTAINABLE_AVIATION_FUEL
   *
   * @param self::PROVENANCE_ENTRY_TYPE_* $provenanceEntryType
   */
  public function setProvenanceEntryType($provenanceEntryType)
  {
    $this->provenanceEntryType = $provenanceEntryType;
  }
  /**
   * @return self::PROVENANCE_ENTRY_TYPE_*
   */
  public function getProvenanceEntryType()
  {
    return $this->provenanceEntryType;
  }
  /**
   * Output only. Strategy for IATA seat area ratios.
   *
   * Accepted values: STRATEGY_UNSPECIFIED, NARROW_AIRCRAFT_BODY,
   * WIDE_AIRCRAFT_BODY
   *
   * @param self::SEAT_AREA_RATIO_IATA_STRATEGY_* $seatAreaRatioIataStrategy
   */
  public function setSeatAreaRatioIataStrategy($seatAreaRatioIataStrategy)
  {
    $this->seatAreaRatioIataStrategy = $seatAreaRatioIataStrategy;
  }
  /**
   * @return self::SEAT_AREA_RATIO_IATA_STRATEGY_*
   */
  public function getSeatAreaRatioIataStrategy()
  {
    return $this->seatAreaRatioIataStrategy;
  }
  /**
   * Output only. Strategy for short-lived climate pollutants.
   *
   * Accepted values: STRATEGY_UNSPECIFIED,
   * AIRCRAFT_MAPPING_FALLBACK_WITH_CORRECTION_FACTOR, AIRCRAFT_MAPPING_EXACT,
   * AIRCRAFT_MAPPING_FALLBACK
   *
   * @param self::SHORT_LIVED_CLIMATE_POLLUTANT_STRATEGY_* $shortLivedClimatePollutantStrategy
   */
  public function setShortLivedClimatePollutantStrategy($shortLivedClimatePollutantStrategy)
  {
    $this->shortLivedClimatePollutantStrategy = $shortLivedClimatePollutantStrategy;
  }
  /**
   * @return self::SHORT_LIVED_CLIMATE_POLLUTANT_STRATEGY_*
   */
  public function getShortLivedClimatePollutantStrategy()
  {
    return $this->shortLivedClimatePollutantStrategy;
  }
  /**
   * Output only. The source of the data.
   *
   * Accepted values: DATA_SOURCE_UNSPECIFIED, EEA, T100, CH_AVIATION, OAG,
   * OPERATING_CARRIER, AIRCRAFT_MODEL_TYPICAL, GLOBAL_DEFAULT, IATA, ICL, ICCT,
   * EASA, UK_DEPARTMENT_FOR_TRANSPORT
   *
   * @param self::SOURCE_* $source
   */
  public function setSource($source)
  {
    $this->source = $source;
  }
  /**
   * @return self::SOURCE_*
   */
  public function getSource()
  {
    return $this->source;
  }
  /**
   * Output only. The version of the source data. For example, "2025/04".
   *
   * @param string $sourceVersion
   */
  public function setSourceVersion($sourceVersion)
  {
    $this->sourceVersion = $sourceVersion;
  }
  /**
   * @return string
   */
  public function getSourceVersion()
  {
    return $this->sourceVersion;
  }
  /**
   * Output only. Strategy for SAF mandates.
   *
   * Accepted values: STRATEGY_UNSPECIFIED, EU_SAF_MANDATE, UK_SAF_MANDATE
   *
   * @param self::SUSTAINABLE_AVIATION_FUEL_STRATEGY_* $sustainableAviationFuelStrategy
   */
  public function setSustainableAviationFuelStrategy($sustainableAviationFuelStrategy)
  {
    $this->sustainableAviationFuelStrategy = $sustainableAviationFuelStrategy;
  }
  /**
   * @return self::SUSTAINABLE_AVIATION_FUEL_STRATEGY_*
   */
  public function getSustainableAviationFuelStrategy()
  {
    return $this->sustainableAviationFuelStrategy;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(EmissionsProvenanceEntry::class, 'Google_Service_TravelImpactModel_EmissionsProvenanceEntry');
