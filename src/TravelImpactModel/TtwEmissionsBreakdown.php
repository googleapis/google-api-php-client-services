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

class TtwEmissionsBreakdown extends \Google\Model
{
  protected $baselineEmissionsGramsPerPaxType = EmissionsGramsPerPax::class;
  protected $baselineEmissionsGramsPerPaxDataType = '';
  protected $safAdjustmentEmissionsGramsPerPaxType = EmissionsGramsPerPax::class;
  protected $safAdjustmentEmissionsGramsPerPaxDataType = '';
  protected $slcpEmissionsBreakdownType = SlcpEmissionsBreakdown::class;
  protected $slcpEmissionsBreakdownDataType = '';

  /**
   * Output only. Per-passenger tank-to-wake emission estimate numbers, assuming
   * exclusively conventional fuel. Only covers Kyoto gases.
   *
   * @param EmissionsGramsPerPax $baselineEmissionsGramsPerPax
   */
  public function setBaselineEmissionsGramsPerPax(EmissionsGramsPerPax $baselineEmissionsGramsPerPax)
  {
    $this->baselineEmissionsGramsPerPax = $baselineEmissionsGramsPerPax;
  }
  /**
   * @return EmissionsGramsPerPax
   */
  public function getBaselineEmissionsGramsPerPax()
  {
    return $this->baselineEmissionsGramsPerPax;
  }
  /**
   * Output only. Change in per-passenger tank-to-wake emission estimate numbers
   * due to the SAF mandate that applies to the flight, relative to
   * `baseline_emissions_grams_per_pax`. This value is typically negative. Only
   * set when a SAF mandate applies to the flight.
   *
   * @param EmissionsGramsPerPax $safAdjustmentEmissionsGramsPerPax
   */
  public function setSafAdjustmentEmissionsGramsPerPax(EmissionsGramsPerPax $safAdjustmentEmissionsGramsPerPax)
  {
    $this->safAdjustmentEmissionsGramsPerPax = $safAdjustmentEmissionsGramsPerPax;
  }
  /**
   * @return EmissionsGramsPerPax
   */
  public function getSafAdjustmentEmissionsGramsPerPax()
  {
    return $this->safAdjustmentEmissionsGramsPerPax;
  }
  /**
   * Output only. Breakdown of per-passenger emission estimate numbers from
   * short-lived climate pollutants (SLCPs).
   *
   * @param SlcpEmissionsBreakdown $slcpEmissionsBreakdown
   */
  public function setSlcpEmissionsBreakdown(SlcpEmissionsBreakdown $slcpEmissionsBreakdown)
  {
    $this->slcpEmissionsBreakdown = $slcpEmissionsBreakdown;
  }
  /**
   * @return SlcpEmissionsBreakdown
   */
  public function getSlcpEmissionsBreakdown()
  {
    return $this->slcpEmissionsBreakdown;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(TtwEmissionsBreakdown::class, 'Google_Service_TravelImpactModel_TtwEmissionsBreakdown');
