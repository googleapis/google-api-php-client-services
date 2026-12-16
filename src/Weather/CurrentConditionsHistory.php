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

class CurrentConditionsHistory extends \Google\Model
{
  protected $maxTemperatureType = Temperature::class;
  protected $maxTemperatureDataType = '';
  protected $minTemperatureType = Temperature::class;
  protected $minTemperatureDataType = '';
  protected $qpfType = QuantitativePrecipitationForecast::class;
  protected $qpfDataType = '';
  protected $snowQpfType = QuantitativePrecipitationForecast::class;
  protected $snowQpfDataType = '';
  protected $temperatureChangeType = Temperature::class;
  protected $temperatureChangeDataType = '';

  /**
   * The maximum (high) temperature in the past 24 hours.
   *
   * @param Temperature $maxTemperature
   */
  public function setMaxTemperature(Temperature $maxTemperature)
  {
    $this->maxTemperature = $maxTemperature;
  }
  /**
   * @return Temperature
   */
  public function getMaxTemperature()
  {
    return $this->maxTemperature;
  }
  /**
   * The minimum (low) temperature in the past 24 hours.
   *
   * @param Temperature $minTemperature
   */
  public function setMinTemperature(Temperature $minTemperature)
  {
    $this->minTemperature = $minTemperature;
  }
  /**
   * @return Temperature
   */
  public function getMinTemperature()
  {
    return $this->minTemperature;
  }
  /**
   * The total liquid water equivalent of all precipitation (rain, snow, ice,
   * etc.) that is predicted to fall over a period of time. Note: QPF is an
   * abbreviation for Quantitative Precipitation Forecast (please see the
   * QuantitativePrecipitationForecast definition for more details).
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
   * The amount of snow that is predicted to fall over a period of time,
   * assuming no melting or compaction. Note: This is the actual snow amount,
   * not its liquid water equivalent. QPF is an abbreviation for Quantitative
   * Precipitation Forecast (please see the QuantitativePrecipitationForecast
   * definition for more details).
   *
   * @param QuantitativePrecipitationForecast $snowQpf
   */
  public function setSnowQpf(QuantitativePrecipitationForecast $snowQpf)
  {
    $this->snowQpf = $snowQpf;
  }
  /**
   * @return QuantitativePrecipitationForecast
   */
  public function getSnowQpf()
  {
    return $this->snowQpf;
  }
  /**
   * The current temperature minus the temperature 24 hours ago.
   *
   * @param Temperature $temperatureChange
   */
  public function setTemperatureChange(Temperature $temperatureChange)
  {
    $this->temperatureChange = $temperatureChange;
  }
  /**
   * @return Temperature
   */
  public function getTemperatureChange()
  {
    return $this->temperatureChange;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CurrentConditionsHistory::class, 'Google_Service_Weather_CurrentConditionsHistory');
