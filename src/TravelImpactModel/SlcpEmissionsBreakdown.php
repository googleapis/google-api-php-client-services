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

class SlcpEmissionsBreakdown extends \Google\Model
{
  protected $h2oEmissionsCo2eGramsPerPaxType = EmissionsGramsPerPax::class;
  protected $h2oEmissionsCo2eGramsPerPaxDataType = '';
  protected $noxEmissionsCo2eGramsPerPaxType = EmissionsGramsPerPax::class;
  protected $noxEmissionsCo2eGramsPerPaxDataType = '';
  protected $nvpmEmissionsCo2eGramsPerPaxType = EmissionsGramsPerPax::class;
  protected $nvpmEmissionsCo2eGramsPerPaxDataType = '';
  protected $soxEmissionsCo2eGramsPerPaxType = EmissionsGramsPerPax::class;
  protected $soxEmissionsCo2eGramsPerPaxDataType = '';

  /**
   * Per-passenger H2O emissions converted to CO2e grams per passenger, using
   * GWP100.
   *
   * @param EmissionsGramsPerPax $h2oEmissionsCo2eGramsPerPax
   */
  public function setH2oEmissionsCo2eGramsPerPax(EmissionsGramsPerPax $h2oEmissionsCo2eGramsPerPax)
  {
    $this->h2oEmissionsCo2eGramsPerPax = $h2oEmissionsCo2eGramsPerPax;
  }
  /**
   * @return EmissionsGramsPerPax
   */
  public function getH2oEmissionsCo2eGramsPerPax()
  {
    return $this->h2oEmissionsCo2eGramsPerPax;
  }
  /**
   * Per-passenger NOx emissions converted to CO2e grams per passenger, using
   * GWP100.
   *
   * @param EmissionsGramsPerPax $noxEmissionsCo2eGramsPerPax
   */
  public function setNoxEmissionsCo2eGramsPerPax(EmissionsGramsPerPax $noxEmissionsCo2eGramsPerPax)
  {
    $this->noxEmissionsCo2eGramsPerPax = $noxEmissionsCo2eGramsPerPax;
  }
  /**
   * @return EmissionsGramsPerPax
   */
  public function getNoxEmissionsCo2eGramsPerPax()
  {
    return $this->noxEmissionsCo2eGramsPerPax;
  }
  /**
   * Per-passenger non-volatile particulate matter (nvPM) emissions converted to
   * CO2e grams per passenger, using GWP100.
   *
   * @param EmissionsGramsPerPax $nvpmEmissionsCo2eGramsPerPax
   */
  public function setNvpmEmissionsCo2eGramsPerPax(EmissionsGramsPerPax $nvpmEmissionsCo2eGramsPerPax)
  {
    $this->nvpmEmissionsCo2eGramsPerPax = $nvpmEmissionsCo2eGramsPerPax;
  }
  /**
   * @return EmissionsGramsPerPax
   */
  public function getNvpmEmissionsCo2eGramsPerPax()
  {
    return $this->nvpmEmissionsCo2eGramsPerPax;
  }
  /**
   * Per-passenger SOx emissions converted to CO2e grams per passenger, using
   * GWP100.
   *
   * @param EmissionsGramsPerPax $soxEmissionsCo2eGramsPerPax
   */
  public function setSoxEmissionsCo2eGramsPerPax(EmissionsGramsPerPax $soxEmissionsCo2eGramsPerPax)
  {
    $this->soxEmissionsCo2eGramsPerPax = $soxEmissionsCo2eGramsPerPax;
  }
  /**
   * @return EmissionsGramsPerPax
   */
  public function getSoxEmissionsCo2eGramsPerPax()
  {
    return $this->soxEmissionsCo2eGramsPerPax;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SlcpEmissionsBreakdown::class, 'Google_Service_TravelImpactModel_SlcpEmissionsBreakdown');
