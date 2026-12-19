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

class GoogleCloudDataplexV1DataQualityRollupDimensionResult extends \Google\Model
{
  protected $dimensionType = GoogleCloudDataplexV1DataQualityRollupDimensionThreshold::class;
  protected $dimensionDataType = '';
  /**
   * Output only. Number of member assets evaluated for this dimension in a Data
   * Product scan.
   *
   * @var int
   */
  public $evaluatedAssetCount;
  /**
   * Output only. Whether the dimension passed or failed.
   *
   * @var bool
   */
  public $passed;
  /**
   * Output only. The dimension-level data quality score for this data scan
   * job.The score ranges between 0.0, 100.0.
   *
   * @var float
   */
  public $score;

  /**
   * Output only. The dimension config specified in the DataQualityRollupSpec,
   * as is.
   *
   * @param GoogleCloudDataplexV1DataQualityRollupDimensionThreshold $dimension
   */
  public function setDimension(GoogleCloudDataplexV1DataQualityRollupDimensionThreshold $dimension)
  {
    $this->dimension = $dimension;
  }
  /**
   * @return GoogleCloudDataplexV1DataQualityRollupDimensionThreshold
   */
  public function getDimension()
  {
    return $this->dimension;
  }
  /**
   * Output only. Number of member assets evaluated for this dimension in a Data
   * Product scan.
   *
   * @param int $evaluatedAssetCount
   */
  public function setEvaluatedAssetCount($evaluatedAssetCount)
  {
    $this->evaluatedAssetCount = $evaluatedAssetCount;
  }
  /**
   * @return int
   */
  public function getEvaluatedAssetCount()
  {
    return $this->evaluatedAssetCount;
  }
  /**
   * Output only. Whether the dimension passed or failed.
   *
   * @param bool $passed
   */
  public function setPassed($passed)
  {
    $this->passed = $passed;
  }
  /**
   * @return bool
   */
  public function getPassed()
  {
    return $this->passed;
  }
  /**
   * Output only. The dimension-level data quality score for this data scan
   * job.The score ranges between 0.0, 100.0.
   *
   * @param float $score
   */
  public function setScore($score)
  {
    $this->score = $score;
  }
  /**
   * @return float
   */
  public function getScore()
  {
    return $this->score;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1DataQualityRollupDimensionResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRollupDimensionResult');
