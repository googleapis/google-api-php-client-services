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

class PrecipitationSegment extends \Google\Model
{
  /**
   * Unknown precipitation intensity.
   */
  public const INTENSITY_PRECIPITATION_INTENSITY_UNSPECIFIED = 'PRECIPITATION_INTENSITY_UNSPECIFIED';
  /**
   * No precipitation intensity.
   */
  public const INTENSITY_NO_INTENSITY = 'NO_INTENSITY';
  /**
   * Light precipitation intensity.
   */
  public const INTENSITY_LIGHT = 'LIGHT';
  /**
   * Moderate precipitation intensity.
   */
  public const INTENSITY_MODERATE = 'MODERATE';
  /**
   * Heavy precipitation intensity.
   */
  public const INTENSITY_HEAVY = 'HEAVY';
  /**
   * Mid-light precipitation intensity.
   */
  public const INTENSITY_MID_LIGHT = 'MID_LIGHT';
  /**
   * Mid-moderate precipitation intensity.
   */
  public const INTENSITY_MID_MODERATE = 'MID_MODERATE';
  /**
   * Mid-heavy precipitation intensity.
   */
  public const INTENSITY_MID_HEAVY = 'MID_HEAVY';
  /**
   * Unspecified precipitation type.
   */
  public const TYPE_DOMINANT_PRECIPITATION_TYPE_UNSPECIFIED = 'DOMINANT_PRECIPITATION_TYPE_UNSPECIFIED';
  /**
   * No precipitation.
   */
  public const TYPE_NONE = 'NONE';
  /**
   * Rain.
   */
  public const TYPE_RAIN = 'RAIN';
  /**
   * Snow.
   */
  public const TYPE_SNOW = 'SNOW';
  /**
   * Hail.
   */
  public const TYPE_HAIL = 'HAIL';
  /**
   * Precipitation intensity of the segment.
   *
   * @var string
   */
  public $intensity;
  /**
   * The chance of precipitation. Values are in percentages ranging from 0 to
   * 100.
   *
   * @var int
   */
  public $probability;
  protected $qpfType = QuantitativePrecipitationForecast::class;
  protected $qpfDataType = '';
  protected $snowfallAmountType = QuantitativePrecipitationForecast::class;
  protected $snowfallAmountDataType = '';
  protected $timeFrameType = Interval::class;
  protected $timeFrameDataType = '';
  /**
   * The type of precipitation.
   *
   * @var string
   */
  public $type;

  /**
   * Precipitation intensity of the segment.
   *
   * Accepted values: PRECIPITATION_INTENSITY_UNSPECIFIED, NO_INTENSITY, LIGHT,
   * MODERATE, HEAVY, MID_LIGHT, MID_MODERATE, MID_HEAVY
   *
   * @param self::INTENSITY_* $intensity
   */
  public function setIntensity($intensity)
  {
    $this->intensity = $intensity;
  }
  /**
   * @return self::INTENSITY_*
   */
  public function getIntensity()
  {
    return $this->intensity;
  }
  /**
   * The chance of precipitation. Values are in percentages ranging from 0 to
   * 100.
   *
   * @param int $probability
   */
  public function setProbability($probability)
  {
    $this->probability = $probability;
  }
  /**
   * @return int
   */
  public function getProbability()
  {
    return $this->probability;
  }
  /**
   * Quantitative precipitation forecast
   *
   * @param QuantitativePrecipitationForecast $qpf
   */
  public function setQpf(QuantitativePrecipitationForecast $qpf)
  {
    $this->qpf = $qpf;
  }
  /**
   * @return QuantitativePrecipitationForecast
   */
  public function getQpf()
  {
    return $this->qpf;
  }
  /**
   * Snow quantitative precipitation forecast
   *
   * @param QuantitativePrecipitationForecast $snowfallAmount
   */
  public function setSnowfallAmount(QuantitativePrecipitationForecast $snowfallAmount)
  {
    $this->snowfallAmount = $snowfallAmount;
  }
  /**
   * @return QuantitativePrecipitationForecast
   */
  public function getSnowfallAmount()
  {
    return $this->snowfallAmount;
  }
  /**
   * The timeframe relevant to the segment.
   *
   * @param Interval $timeFrame
   */
  public function setTimeFrame(Interval $timeFrame)
  {
    $this->timeFrame = $timeFrame;
  }
  /**
   * @return Interval
   */
  public function getTimeFrame()
  {
    return $this->timeFrame;
  }
  /**
   * The type of precipitation.
   *
   * Accepted values: DOMINANT_PRECIPITATION_TYPE_UNSPECIFIED, NONE, RAIN, SNOW,
   * HAIL
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PrecipitationSegment::class, 'Google_Service_Weather_PrecipitationSegment');
