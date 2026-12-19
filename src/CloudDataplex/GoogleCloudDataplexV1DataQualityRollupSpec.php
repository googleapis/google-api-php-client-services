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

class GoogleCloudDataplexV1DataQualityRollupSpec extends \Google\Collection
{
  protected $collection_key = 'dimensionThresholds';
  /**
   * Optional. If set, the latest DataScan job result will be published as
   * Dataplex Universal Catalog metadata.
   *
   * @var bool
   */
  public $catalogPublishingEnabled;
  protected $dimensionThresholdsType = GoogleCloudDataplexV1DataQualityRollupDimensionThreshold::class;
  protected $dimensionThresholdsDataType = 'array';
  /**
   * Optional. The minimum passing quality score threshold in 0.0, 100.0.
   *
   * @var float
   */
  public $overallScoreThreshold;

  /**
   * Optional. If set, the latest DataScan job result will be published as
   * Dataplex Universal Catalog metadata.
   *
   * @param bool $catalogPublishingEnabled
   */
  public function setCatalogPublishingEnabled($catalogPublishingEnabled)
  {
    $this->catalogPublishingEnabled = $catalogPublishingEnabled;
  }
  /**
   * @return bool
   */
  public function getCatalogPublishingEnabled()
  {
    return $this->catalogPublishingEnabled;
  }
  /**
   * Optional. The dimension thresholds for the data quality rollup scan.
   *
   * @param GoogleCloudDataplexV1DataQualityRollupDimensionThreshold[] $dimensionThresholds
   */
  public function setDimensionThresholds($dimensionThresholds)
  {
    $this->dimensionThresholds = $dimensionThresholds;
  }
  /**
   * @return GoogleCloudDataplexV1DataQualityRollupDimensionThreshold[]
   */
  public function getDimensionThresholds()
  {
    return $this->dimensionThresholds;
  }
  /**
   * Optional. The minimum passing quality score threshold in 0.0, 100.0.
   *
   * @param float $overallScoreThreshold
   */
  public function setOverallScoreThreshold($overallScoreThreshold)
  {
    $this->overallScoreThreshold = $overallScoreThreshold;
  }
  /**
   * @return float
   */
  public function getOverallScoreThreshold()
  {
    return $this->overallScoreThreshold;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1DataQualityRollupSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRollupSpec');
