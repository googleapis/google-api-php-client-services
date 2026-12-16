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

namespace Google\Service\Weather;

class PublicAlerts extends \Google\Collection
{
  /**
   * Certainty not known.
   */
  public const CERTAINTY_CERTAINTY_UNKNOWN = 'CERTAINTY_UNKNOWN';
  /**
   * Determined to have occurred or to be ongoing.
   */
  public const CERTAINTY_OBSERVED = 'OBSERVED';
  /**
   * Very likely.
   */
  public const CERTAINTY_VERY_LIKELY = 'VERY_LIKELY';
  /**
   * Likely (p > ~50%).
   */
  public const CERTAINTY_LIKELY = 'LIKELY';
  /**
   * Possible but not likely (p <= ~50%).
   */
  public const CERTAINTY_POSSIBLE = 'POSSIBLE';
  /**
   * Unlikely (p ~ 0%).
   */
  public const CERTAINTY_UNLIKELY = 'UNLIKELY';
  /**
   * Unspecified weather event type.
   */
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  /**
   * Acid rain event.
   */
  public const EVENT_TYPE_ACID_RAIN = 'ACID_RAIN';
  /**
   * Aftershock event.
   */
  public const EVENT_TYPE_AFTERSHOCK = 'AFTERSHOCK';
  /**
   * Avalanche event.
   */
  public const EVENT_TYPE_AVALANCHE = 'AVALANCHE';
  /**
   * Blizzard event.
   */
  public const EVENT_TYPE_BLIZZARD = 'BLIZZARD';
  /**
   * Blowing snow event.
   */
  public const EVENT_TYPE_BLOWING_SNOW = 'BLOWING_SNOW';
  /**
   * Bushfire event.
   */
  public const EVENT_TYPE_BUSHFIRE = 'BUSHFIRE';
  /**
   * Coastal flood event.
   */
  public const EVENT_TYPE_COASTAL_FLOOD = 'COASTAL_FLOOD';
  /**
   * Coastal hazard event.
   */
  public const EVENT_TYPE_COASTAL_HAZARD = 'COASTAL_HAZARD';
  /**
   * Cold event.
   */
  public const EVENT_TYPE_COLD = 'COLD';
  /**
   * Cyclone event.
   */
  public const EVENT_TYPE_CYCLONE = 'CYCLONE';
  /**
   * Drought event.
   */
  public const EVENT_TYPE_DROUGHT = 'DROUGHT';
  /**
   * Dust storm event.
   */
  public const EVENT_TYPE_DUST_STORM = 'DUST_STORM';
  /**
   * Earthquake event.
   */
  public const EVENT_TYPE_EARTHQUAKE = 'EARTHQUAKE';
  /**
   * Extra tropical cyclone event.
   */
  public const EVENT_TYPE_EXTRATROPICAL_CYCLONE = 'EXTRATROPICAL_CYCLONE';
  /**
   * Fire event.
   */
  public const EVENT_TYPE_FIRE = 'FIRE';
  /**
   * Fire weather event.
   */
  public const EVENT_TYPE_FIRE_WEATHER = 'FIRE_WEATHER';
  /**
   * Flash flood event.
   */
  public const EVENT_TYPE_FLASH_FLOOD = 'FLASH_FLOOD';
  /**
   * Flood event.
   */
  public const EVENT_TYPE_FLOOD = 'FLOOD';
  /**
   * Fog event.
   */
  public const EVENT_TYPE_FOG = 'FOG';
  /**
   * Freezing event.
   */
  public const EVENT_TYPE_FREEZING = 'FREEZING';
  /**
   * Freezing air temperature event.
   */
  public const EVENT_TYPE_FREEZING_AIR_TEMPERATURE = 'FREEZING_AIR_TEMPERATURE';
  /**
   * Freezing drizzle event.
   */
  public const EVENT_TYPE_FREEZING_DRIZZLE = 'FREEZING_DRIZZLE';
  /**
   * Freezing rain event.
   */
  public const EVENT_TYPE_FREEZING_RAIN_EVENT = 'FREEZING_RAIN_EVENT';
  /**
   * Frost event.
   */
  public const EVENT_TYPE_FROST = 'FROST';
  /**
   * Gale event.
   */
  public const EVENT_TYPE_GALE = 'GALE';
  /**
   * Glaze event.
   */
  public const EVENT_TYPE_GLAZE = 'GLAZE';
  /**
   * Hail event.
   */
  public const EVENT_TYPE_HAIL = 'HAIL';
  /**
   * Hazardous seas event.
   */
  public const EVENT_TYPE_HAZARDOUS_SEAS = 'HAZARDOUS_SEAS';
  /**
   * Heat event.
   */
  public const EVENT_TYPE_HEAT = 'HEAT';
  /**
   * Humidity event.
   */
  public const EVENT_TYPE_HUMIDITY = 'HUMIDITY';
  /**
   * Hurricane event.
   */
  public const EVENT_TYPE_HURRICANE = 'HURRICANE';
  /**
   * Ice storm event.
   */
  public const EVENT_TYPE_ICE_STORM = 'ICE_STORM';
  /**
   * Industrial fire event.
   */
  public const EVENT_TYPE_INDUSTRIAL_FIRE = 'INDUSTRIAL_FIRE';
  /**
   * Lake effect snow event.
   */
  public const EVENT_TYPE_LAKE_EFFECT_SNOW = 'LAKE_EFFECT_SNOW';
  /**
   * Landslide event.
   */
  public const EVENT_TYPE_LANDSLIDE = 'LANDSLIDE';
  /**
   * Monsoon event.
   */
  public const EVENT_TYPE_MONSOON = 'MONSOON';
  /**
   * Muddy flood event.
   */
  public const EVENT_TYPE_MUDDY_FLOOD = 'MUDDY_FLOOD';
  /**
   * Outflow event.
   */
  public const EVENT_TYPE_OUTFLOW = 'OUTFLOW';
  /**
   * Radiation event.
   */
  public const EVENT_TYPE_RADIATION = 'RADIATION';
  /**
   * Rain event.
   */
  public const EVENT_TYPE_RAIN_EVENT = 'RAIN_EVENT';
  /**
   * River flooding event.
   */
  public const EVENT_TYPE_RIVER_FLOODING = 'RIVER_FLOODING';
  /**
   * Severe thunderstorm warning event.
   */
  public const EVENT_TYPE_SEVERE_THUNDERSTORM_WARNING = 'SEVERE_THUNDERSTORM_WARNING';
  /**
   * Snowsquall event.
   */
  public const EVENT_TYPE_SNOWSQUALL = 'SNOWSQUALL';
  /**
   * Snow event.
   */
  public const EVENT_TYPE_SNOW_EVENT = 'SNOW_EVENT';
  /**
   * Storm event.
   */
  public const EVENT_TYPE_STORM = 'STORM';
  /**
   * Storm surge event.
   */
  public const EVENT_TYPE_STORM_SURGE = 'STORM_SURGE';
  /**
   * Thunder event.
   */
  public const EVENT_TYPE_THUNDER = 'THUNDER';
  /**
   * Thunderstorm event.
   */
  public const EVENT_TYPE_THUNDERSTORM = 'THUNDERSTORM';
  /**
   * Tornado event.
   */
  public const EVENT_TYPE_TORNADO = 'TORNADO';
  /**
   * Tornado warning event.
   */
  public const EVENT_TYPE_TORNADO_WARNING = 'TORNADO_WARNING';
  /**
   * Tropical cyclone event.
   */
  public const EVENT_TYPE_TROPICAL_CYCLONE = 'TROPICAL_CYCLONE';
  /**
   * Tropical cyclone warnings and watches event.
   */
  public const EVENT_TYPE_TROPICAL_CYCLONE_WARNINGS_AND_WATCHES = 'TROPICAL_CYCLONE_WARNINGS_AND_WATCHES';
  /**
   * Tropical disturbance event.
   */
  public const EVENT_TYPE_TROPICAL_DISTURBANCE = 'TROPICAL_DISTURBANCE';
  /**
   * Tropical storm event.
   */
  public const EVENT_TYPE_TROPICAL_STORM = 'TROPICAL_STORM';
  /**
   * Tsunami event.
   */
  public const EVENT_TYPE_TSUNAMI = 'TSUNAMI';
  /**
   * Typhoon event.
   */
  public const EVENT_TYPE_TYPHOON = 'TYPHOON';
  /**
   * Volcanic ash event.
   */
  public const EVENT_TYPE_VOLCANIC_ASH = 'VOLCANIC_ASH';
  /**
   * Volcanic eruption event.
   */
  public const EVENT_TYPE_VOLCANIC_ERUPTION = 'VOLCANIC_ERUPTION';
  /**
   * Wildfire event.
   */
  public const EVENT_TYPE_WILDFIRE = 'WILDFIRE';
  /**
   * Wind event.
   */
  public const EVENT_TYPE_WIND = 'WIND';
  /**
   * Wind chill event.
   */
  public const EVENT_TYPE_WIND_CHILL = 'WIND_CHILL';
  /**
   * Wind wave event.
   */
  public const EVENT_TYPE_WIND_WAVE = 'WIND_WAVE';
  /**
   * Winter storm event.
   */
  public const EVENT_TYPE_WINTER_STORM = 'WINTER_STORM';
  /**
   * Severity not known.
   */
  public const SEVERITY_SEVERITY_UNKNOWN = 'SEVERITY_UNKNOWN';
  /**
   * Extraordinary threat to life or property.
   */
  public const SEVERITY_EXTREME = 'EXTREME';
  /**
   * Significant threat to life or property.
   */
  public const SEVERITY_SEVERE = 'SEVERE';
  /**
   * Possible threat to life or property.
   */
  public const SEVERITY_MODERATE = 'MODERATE';
  /**
   * Minor threat to life or property.
   */
  public const SEVERITY_MINOR = 'MINOR';
  /**
   * Urgency not known.
   */
  public const URGENCY_URGENCY_UNKNOWN = 'URGENCY_UNKNOWN';
  /**
   * Responsive action SHOULD be taken immediately.
   */
  public const URGENCY_IMMEDIATE = 'IMMEDIATE';
  /**
   * Responsive action SHOULD be taken soon (within next hour).
   */
  public const URGENCY_EXPECTED = 'EXPECTED';
  /**
   * Responsive action SHOULD be taken in the near future.
   */
  public const URGENCY_FUTURE = 'FUTURE';
  /**
   * Responsive action is no longer required.
   */
  public const URGENCY_PAST = 'PAST';
  protected $collection_key = 'safetyRecommendations';
  /**
   * The unique identifier for this alert.
   *
   * @var string
   */
  public $alertId;
  protected $alertTitleType = LocalizedText::class;
  protected $alertTitleDataType = '';
  /**
   * The name of the area where the alert is issued.
   *
   * @var string
   */
  public $areaName;
  /**
   * Optional. The certainty of the alert.
   *
   * @var string
   */
  public $certainty;
  protected $dataSourceType = DataSource::class;
  protected $dataSourceDataType = '';
  /**
   * The latest text describing the alert as issued by the official authority.
   * Please note that while this field should be localized, it is not guaranteed
   * that it will be.
   *
   * @var string
   */
  public $description;
  /**
   * Optional. The type of weather event.
   *
   * @var string
   */
  public $eventType;
  /**
   * The expiration time of the event.
   *
   * @var string
   */
  public $expirationTime;
  /**
   * Instructions recommended by the publisher. Please note that while this
   * field should be localized, it is not guaranteed that it will be.
   *
   * @var string[]
   */
  public $instruction;
  /**
   * A GeoJSON representation of the areas where the alert is issued. The
   * GeoJSON data must be in RFC 7946 format and represent either a Polygon (for
   * a single contiguous area) or a MultiPolygon (for multiple distinct areas).
   * Example: { "type": "Polygon", "coordinates": [ [ [-1, -1], [-1, 0], [0, 0],
   * [-1, -1] ] ] } A sample MultiPolygon GeoJson string looks like: { "type":
   * "MultiPolygon", "coordinates": [ [ [0, 0], [-1, 0], [-1, 1], [0, 0] ], [
   * [0, 0], [-2, 0], [-2, 2], [0, 0] ] ] }
   *
   * @var string
   */
  public $polygon;
  protected $safetyRecommendationsType = SafetyRecommendation::class;
  protected $safetyRecommendationsDataType = 'array';
  /**
   * Optional. The severity level of the alert.
   *
   * @var string
   */
  public $severity;
  /**
   * The start time of the event.
   *
   * @var string
   */
  public $startTime;
  /**
   * The time zone offset from UTC for the location of the alert. The value is
   * formatted as a string ending in 's', e.g., "-14400s" for 4 hours behind
   * UTC.
   *
   * @var string
   */
  public $timezoneOffset;
  /**
   * Optional. The urgency of the alert.
   *
   * @var string
   */
  public $urgency;

  /**
   * The unique identifier for this alert.
   *
   * @param string $alertId
   */
  public function setAlertId($alertId)
  {
    $this->alertId = $alertId;
  }
  /**
   * @return string
   */
  public function getAlertId()
  {
    return $this->alertId;
  }
  /**
   * The localized title for the alert.
   *
   * @param LocalizedText $alertTitle
   */
  public function setAlertTitle(LocalizedText $alertTitle)
  {
    $this->alertTitle = $alertTitle;
  }
  /**
   * @return LocalizedText
   */
  public function getAlertTitle()
  {
    return $this->alertTitle;
  }
  /**
   * The name of the area where the alert is issued.
   *
   * @param string $areaName
   */
  public function setAreaName($areaName)
  {
    $this->areaName = $areaName;
  }
  /**
   * @return string
   */
  public function getAreaName()
  {
    return $this->areaName;
  }
  /**
   * Optional. The certainty of the alert.
   *
   * Accepted values: CERTAINTY_UNKNOWN, OBSERVED, VERY_LIKELY, LIKELY,
   * POSSIBLE, UNLIKELY
   *
   * @param self::CERTAINTY_* $certainty
   */
  public function setCertainty($certainty)
  {
    $this->certainty = $certainty;
  }
  /**
   * @return self::CERTAINTY_*
   */
  public function getCertainty()
  {
    return $this->certainty;
  }
  /**
   * Details of the publisher that issued the alert.
   *
   * @param DataSource $dataSource
   */
  public function setDataSource(DataSource $dataSource)
  {
    $this->dataSource = $dataSource;
  }
  /**
   * @return DataSource
   */
  public function getDataSource()
  {
    return $this->dataSource;
  }
  /**
   * The latest text describing the alert as issued by the official authority.
   * Please note that while this field should be localized, it is not guaranteed
   * that it will be.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Optional. The type of weather event.
   *
   * Accepted values: EVENT_TYPE_UNSPECIFIED, ACID_RAIN, AFTERSHOCK, AVALANCHE,
   * BLIZZARD, BLOWING_SNOW, BUSHFIRE, COASTAL_FLOOD, COASTAL_HAZARD, COLD,
   * CYCLONE, DROUGHT, DUST_STORM, EARTHQUAKE, EXTRATROPICAL_CYCLONE, FIRE,
   * FIRE_WEATHER, FLASH_FLOOD, FLOOD, FOG, FREEZING, FREEZING_AIR_TEMPERATURE,
   * FREEZING_DRIZZLE, FREEZING_RAIN_EVENT, FROST, GALE, GLAZE, HAIL,
   * HAZARDOUS_SEAS, HEAT, HUMIDITY, HURRICANE, ICE_STORM, INDUSTRIAL_FIRE,
   * LAKE_EFFECT_SNOW, LANDSLIDE, MONSOON, MUDDY_FLOOD, OUTFLOW, RADIATION,
   * RAIN_EVENT, RIVER_FLOODING, SEVERE_THUNDERSTORM_WARNING, SNOWSQUALL,
   * SNOW_EVENT, STORM, STORM_SURGE, THUNDER, THUNDERSTORM, TORNADO,
   * TORNADO_WARNING, TROPICAL_CYCLONE, TROPICAL_CYCLONE_WARNINGS_AND_WATCHES,
   * TROPICAL_DISTURBANCE, TROPICAL_STORM, TSUNAMI, TYPHOON, VOLCANIC_ASH,
   * VOLCANIC_ERUPTION, WILDFIRE, WIND, WIND_CHILL, WIND_WAVE, WINTER_STORM
   *
   * @param self::EVENT_TYPE_* $eventType
   */
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  /**
   * @return self::EVENT_TYPE_*
   */
  public function getEventType()
  {
    return $this->eventType;
  }
  /**
   * The expiration time of the event.
   *
   * @param string $expirationTime
   */
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  /**
   * @return string
   */
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  /**
   * Instructions recommended by the publisher. Please note that while this
   * field should be localized, it is not guaranteed that it will be.
   *
   * @param string[] $instruction
   */
  public function setInstruction($instruction)
  {
    $this->instruction = $instruction;
  }
  /**
   * @return string[]
   */
  public function getInstruction()
  {
    return $this->instruction;
  }
  /**
   * A GeoJSON representation of the areas where the alert is issued. The
   * GeoJSON data must be in RFC 7946 format and represent either a Polygon (for
   * a single contiguous area) or a MultiPolygon (for multiple distinct areas).
   * Example: { "type": "Polygon", "coordinates": [ [ [-1, -1], [-1, 0], [0, 0],
   * [-1, -1] ] ] } A sample MultiPolygon GeoJson string looks like: { "type":
   * "MultiPolygon", "coordinates": [ [ [0, 0], [-1, 0], [-1, 1], [0, 0] ], [
   * [0, 0], [-2, 0], [-2, 2], [0, 0] ] ] }
   *
   * @param string $polygon
   */
  public function setPolygon($polygon)
  {
    $this->polygon = $polygon;
  }
  /**
   * @return string
   */
  public function getPolygon()
  {
    return $this->polygon;
  }
  /**
   * Safety recommendations directive to the user, these can be provided by the
   * publisher or other authorities.
   *
   * @param SafetyRecommendation[] $safetyRecommendations
   */
  public function setSafetyRecommendations($safetyRecommendations)
  {
    $this->safetyRecommendations = $safetyRecommendations;
  }
  /**
   * @return SafetyRecommendation[]
   */
  public function getSafetyRecommendations()
  {
    return $this->safetyRecommendations;
  }
  /**
   * Optional. The severity level of the alert.
   *
   * Accepted values: SEVERITY_UNKNOWN, EXTREME, SEVERE, MODERATE, MINOR
   *
   * @param self::SEVERITY_* $severity
   */
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  /**
   * @return self::SEVERITY_*
   */
  public function getSeverity()
  {
    return $this->severity;
  }
  /**
   * The start time of the event.
   *
   * @param string $startTime
   */
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  /**
   * @return string
   */
  public function getStartTime()
  {
    return $this->startTime;
  }
  /**
   * The time zone offset from UTC for the location of the alert. The value is
   * formatted as a string ending in 's', e.g., "-14400s" for 4 hours behind
   * UTC.
   *
   * @param string $timezoneOffset
   */
  public function setTimezoneOffset($timezoneOffset)
  {
    $this->timezoneOffset = $timezoneOffset;
  }
  /**
   * @return string
   */
  public function getTimezoneOffset()
  {
    return $this->timezoneOffset;
  }
  /**
   * Optional. The urgency of the alert.
   *
   * Accepted values: URGENCY_UNKNOWN, IMMEDIATE, EXPECTED, FUTURE, PAST
   *
   * @param self::URGENCY_* $urgency
   */
  public function setUrgency($urgency)
  {
    $this->urgency = $urgency;
  }
  /**
   * @return self::URGENCY_*
   */
  public function getUrgency()
  {
    return $this->urgency;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PublicAlerts::class, 'Google_Service_Weather_PublicAlerts');
