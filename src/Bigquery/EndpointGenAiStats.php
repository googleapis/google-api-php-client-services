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

namespace Google\Service\Bigquery;

class EndpointGenAiStats extends \Google\Collection
{
  /**
   * Unspecified request traffic type.
   */
  public const TRAFFIC_TYPE_TRAFFIC_TYPE_UNSPECIFIED = 'TRAFFIC_TYPE_UNSPECIFIED';
  /**
   * Type for Pay-As-You-Go traffic.
   */
  public const TRAFFIC_TYPE_ON_DEMAND = 'ON_DEMAND';
  /**
   * Type for Provisioned Throughput traffic.
   */
  public const TRAFFIC_TYPE_PROVISIONED_THROUGHPUT = 'PROVISIONED_THROUGHPUT';
  protected $collection_key = 'promptTokensDetails';
  protected $cacheTokensDetailsType = ModalityTokenCount::class;
  protected $cacheTokensDetailsDataType = 'array';
  protected $candidatesTokensDetailsType = ModalityTokenCount::class;
  protected $candidatesTokensDetailsDataType = 'array';
  /**
   * Name of model endpoint that returns token information. e.g.
   * gemini-2.0-flash, text-embedding-004, etc
   *
   * @var string
   */
  public $endpoint;
  protected $promptTokensDetailsType = ModalityTokenCount::class;
  protected $promptTokensDetailsDataType = 'array';
  /**
   * Total number of tokens present in thoughts output.
   *
   * @var string
   */
  public $thoughtsTokenCount;
  /**
   * Traffic type. This shows whether a request consumes Pay-As-You-Go or
   * Provisioned Throughput quota.
   *
   * @var string
   */
  public $trafficType;

  /**
   * List of modalities that were cached in the request input. There will be one
   * ModalityTokenCount per modality and hence cache_tokens_details will be at
   * most size N where N is the number of supported modalities.
   *
   * @param ModalityTokenCount[] $cacheTokensDetails
   */
  public function setCacheTokensDetails($cacheTokensDetails)
  {
    $this->cacheTokensDetails = $cacheTokensDetails;
  }
  /**
   * @return ModalityTokenCount[]
   */
  public function getCacheTokensDetails()
  {
    return $this->cacheTokensDetails;
  }
  /**
   * List of modalities that were returned in the response. There will be one
   * ModalityTokenCount per modality and hence candidates_tokens_details will be
   * at most size N where N is the number of supported modalities.
   *
   * @param ModalityTokenCount[] $candidatesTokensDetails
   */
  public function setCandidatesTokensDetails($candidatesTokensDetails)
  {
    $this->candidatesTokensDetails = $candidatesTokensDetails;
  }
  /**
   * @return ModalityTokenCount[]
   */
  public function getCandidatesTokensDetails()
  {
    return $this->candidatesTokensDetails;
  }
  /**
   * Name of model endpoint that returns token information. e.g.
   * gemini-2.0-flash, text-embedding-004, etc
   *
   * @param string $endpoint
   */
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  /**
   * @return string
   */
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  /**
   * List of modalities that were processed in the request input. There will be
   * one ModalityTokenCount per modality and hence prompt_tokens_details will be
   * at most size N where N is the number of supported modalities.
   *
   * @param ModalityTokenCount[] $promptTokensDetails
   */
  public function setPromptTokensDetails($promptTokensDetails)
  {
    $this->promptTokensDetails = $promptTokensDetails;
  }
  /**
   * @return ModalityTokenCount[]
   */
  public function getPromptTokensDetails()
  {
    return $this->promptTokensDetails;
  }
  /**
   * Total number of tokens present in thoughts output.
   *
   * @param string $thoughtsTokenCount
   */
  public function setThoughtsTokenCount($thoughtsTokenCount)
  {
    $this->thoughtsTokenCount = $thoughtsTokenCount;
  }
  /**
   * @return string
   */
  public function getThoughtsTokenCount()
  {
    return $this->thoughtsTokenCount;
  }
  /**
   * Traffic type. This shows whether a request consumes Pay-As-You-Go or
   * Provisioned Throughput quota.
   *
   * Accepted values: TRAFFIC_TYPE_UNSPECIFIED, ON_DEMAND,
   * PROVISIONED_THROUGHPUT
   *
   * @param self::TRAFFIC_TYPE_* $trafficType
   */
  public function setTrafficType($trafficType)
  {
    $this->trafficType = $trafficType;
  }
  /**
   * @return self::TRAFFIC_TYPE_*
   */
  public function getTrafficType()
  {
    return $this->trafficType;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(EndpointGenAiStats::class, 'Google_Service_Bigquery_EndpointGenAiStats');
