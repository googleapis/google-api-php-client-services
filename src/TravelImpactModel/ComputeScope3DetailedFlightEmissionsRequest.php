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

class ComputeScope3DetailedFlightEmissionsRequest extends \Google\Collection
{
  protected $collection_key = 'flights';
  protected $flightsType = Scope3FlightSegment::class;
  protected $flightsDataType = 'array';
  protected $modelVersionType = ModelVersion::class;
  protected $modelVersionDataType = '';

  /**
   * Required. Flights to return detailed emission estimates for.
   *
   * @param Scope3FlightSegment[] $flights
   */
  public function setFlights($flights)
  {
    $this->flights = $flights;
  }
  /**
   * @return Scope3FlightSegment[]
   */
  public function getFlights()
  {
    return $this->flights;
  }
  /**
   * Optional. The model version under which emission estimates for all flights
   * in this request were computed. If not specified, the latest supported Scope
   * 3 model version is used. Only the major version is used to match the Scope
   * 3 model version (e.g. `{"major": 2}`); minor, patch, and dated fields are
   * ignored. See [TIM versioning](https://github.com/google/travel-impact-
   * model/blob/main/projects/scope3_cat6_flight_emissions.md#tim-versioning)
   * for available Scope 3 model versions.
   *
   * @param ModelVersion $modelVersion
   */
  public function setModelVersion(ModelVersion $modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  /**
   * @return ModelVersion
   */
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ComputeScope3DetailedFlightEmissionsRequest::class, 'Google_Service_TravelImpactModel_ComputeScope3DetailedFlightEmissionsRequest');
