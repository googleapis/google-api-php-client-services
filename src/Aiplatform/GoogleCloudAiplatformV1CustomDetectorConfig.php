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

namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CustomDetectorConfig extends \Google\Collection
{
  protected $collection_key = 'filters';
  protected $anomalyAnalysisType = GoogleCloudAiplatformV1CustomDetectorConfigAnomalyAnalysis::class;
  protected $anomalyAnalysisDataType = '';
  /**
   * Optional. How the entries in `filters` combine, as a join over their
   * 1-based positions, for example "1 AND 2" or "1 OR 2 OR 3". The operators
   * are uppercase "AND" and "OR", and each level uses only one of them. To
   * combine both, put one inside parentheses, as in "(1 AND 2) OR 3".
   * Parentheses nest at most one level, and every filter must appear. Required
   * when `filters` holds more than one entry, and validated whenever set.
   *
   * @var string
   */
  public $filterCombination;
  protected $filtersType = GoogleCloudAiplatformV1CustomDetectorConfigFilter::class;
  protected $filtersDataType = 'array';

  /**
   * Optional. The anomaly criterion evaluated by an LLM against the sessions
   * the filters admitted, or against every session when no filter is set.
   *
   * @param GoogleCloudAiplatformV1CustomDetectorConfigAnomalyAnalysis $anomalyAnalysis
   */
  public function setAnomalyAnalysis(GoogleCloudAiplatformV1CustomDetectorConfigAnomalyAnalysis $anomalyAnalysis)
  {
    $this->anomalyAnalysis = $anomalyAnalysis;
  }
  /**
   * @return GoogleCloudAiplatformV1CustomDetectorConfigAnomalyAnalysis
   */
  public function getAnomalyAnalysis()
  {
    return $this->anomalyAnalysis;
  }
  /**
   * Optional. How the entries in `filters` combine, as a join over their
   * 1-based positions, for example "1 AND 2" or "1 OR 2 OR 3". The operators
   * are uppercase "AND" and "OR", and each level uses only one of them. To
   * combine both, put one inside parentheses, as in "(1 AND 2) OR 3".
   * Parentheses nest at most one level, and every filter must appear. Required
   * when `filters` holds more than one entry, and validated whenever set.
   *
   * @param string $filterCombination
   */
  public function setFilterCombination($filterCombination)
  {
    $this->filterCombination = $filterCombination;
  }
  /**
   * @return string
   */
  public function getFilterCombination()
  {
    return $this->filterCombination;
  }
  /**
   * Optional. Deterministic predicates a session must satisfy. At most five.
   *
   * @param GoogleCloudAiplatformV1CustomDetectorConfigFilter[] $filters
   */
  public function setFilters($filters)
  {
    $this->filters = $filters;
  }
  /**
   * @return GoogleCloudAiplatformV1CustomDetectorConfigFilter[]
   */
  public function getFilters()
  {
    return $this->filters;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1CustomDetectorConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CustomDetectorConfig');
