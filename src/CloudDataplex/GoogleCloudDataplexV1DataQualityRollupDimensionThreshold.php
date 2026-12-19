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

namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRollupDimensionThreshold extends \Google\Model
{
  /**
   * Required. The name of the dimension. Only predefined dimensions are
   * supported. Allowed values are: COMPLETENESS, ACCURACY, CONSISTENCY,
   * VALIDITY, UNIQUENESS, FRESHNESS, and VOLUME.
   *
   * @var string
   */
  public $name;
  /**
   * Required. The minimum passing quality score threshold in 0.0, 100.0.
   *
   * @var float
   */
  public $threshold;

  /**
   * Required. The name of the dimension. Only predefined dimensions are
   * supported. Allowed values are: COMPLETENESS, ACCURACY, CONSISTENCY,
   * VALIDITY, UNIQUENESS, FRESHNESS, and VOLUME.
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Required. The minimum passing quality score threshold in 0.0, 100.0.
   *
   * @param float $threshold
   */
  public function setThreshold($threshold)
  {
    $this->threshold = $threshold;
  }
  /**
   * @return float
   */
  public function getThreshold()
  {
    return $this->threshold;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1DataQualityRollupDimensionThreshold::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRollupDimensionThreshold');
