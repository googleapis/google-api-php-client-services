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

class Scope3FlightWithDetailedEmissions extends \Google\Model
{
  protected $emissionsMetadataType = Scope3EmissionsMetadata::class;
  protected $emissionsMetadataDataType = '';
  protected $flightEmissionsType = Scope3FlightEmissions::class;
  protected $flightEmissionsDataType = '';

  /**
   * Additional metadata about the flight emissions calculation, including data
   * provenance and external references.
   *
   * @param Scope3EmissionsMetadata $emissionsMetadata
   */
  public function setEmissionsMetadata(Scope3EmissionsMetadata $emissionsMetadata)
  {
    $this->emissionsMetadata = $emissionsMetadata;
  }
  /**
   * @return Scope3EmissionsMetadata
   */
  public function getEmissionsMetadata()
  {
    return $this->emissionsMetadata;
  }
  /**
   * All the flight emissions data.
   *
   * @param Scope3FlightEmissions $flightEmissions
   */
  public function setFlightEmissions(Scope3FlightEmissions $flightEmissions)
  {
    $this->flightEmissions = $flightEmissions;
  }
  /**
   * @return Scope3FlightEmissions
   */
  public function getFlightEmissions()
  {
    return $this->flightEmissions;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Scope3FlightWithDetailedEmissions::class, 'Google_Service_TravelImpactModel_Scope3FlightWithDetailedEmissions');
