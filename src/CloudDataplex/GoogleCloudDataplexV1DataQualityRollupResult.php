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

class GoogleCloudDataplexV1DataQualityRollupResult extends \Google\Collection
{
  protected $collection_key = 'dimensionResults';
  protected $catalogPublishingStatusType = GoogleCloudDataplexV1DataScanCatalogPublishingStatus::class;
  protected $catalogPublishingStatusDataType = '';
  protected $dimensionResultsType = GoogleCloudDataplexV1DataQualityRollupDimensionResult::class;
  protected $dimensionResultsDataType = 'array';
  /**
   * Output only. Overall data quality result -- true if all thresholds passed.
   *
   * @var bool
   */
  public $passed;
  /**
   * Output only. The overall data quality score in 0.0, 100.0.
   *
   * @var float
   */
  public $score;

  /**
   * Output only. The status of publishing the data scan as Dataplex Universal
   * Catalog metadata.
   *
   * @param GoogleCloudDataplexV1DataScanCatalogPublishingStatus $catalogPublishingStatus
   */
  public function setCatalogPublishingStatus(GoogleCloudDataplexV1DataScanCatalogPublishingStatus $catalogPublishingStatus)
  {
    $this->catalogPublishingStatus = $catalogPublishingStatus;
  }
  /**
   * @return GoogleCloudDataplexV1DataScanCatalogPublishingStatus
   */
  public function getCatalogPublishingStatus()
  {
    return $this->catalogPublishingStatus;
  }
  /**
   * Output only. A list of results at the dimension level.
   *
   * @param GoogleCloudDataplexV1DataQualityRollupDimensionResult[] $dimensionResults
   */
  public function setDimensionResults($dimensionResults)
  {
    $this->dimensionResults = $dimensionResults;
  }
  /**
   * @return GoogleCloudDataplexV1DataQualityRollupDimensionResult[]
   */
  public function getDimensionResults()
  {
    return $this->dimensionResults;
  }
  /**
   * Output only. Overall data quality result -- true if all thresholds passed.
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
   * Output only. The overall data quality score in 0.0, 100.0.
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
class_alias(GoogleCloudDataplexV1DataQualityRollupResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRollupResult');
