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

namespace Google\Service\NetworkServices;

class TracingConfiguration extends \Google\Collection
{
  protected $collection_key = 'customSpanAttributes';
  protected $customSpanAttributesType = TracingConfigurationCustomSpanAttribute::class;
  protected $customSpanAttributesDataType = 'array';
  protected $parentBasedSamplingType = TracingConfigurationParentBasedSampling::class;
  protected $parentBasedSamplingDataType = '';
  /**
   * Optional. Specifies the tracing sampling rate. The sampling rate is a float
   * number in the interval [0, 1]. The sampling rate is applied to all requests
   * to the targeted resources. The default value is 0.0.
   *
   * @var float
   */
  public $samplingRate;

  /**
   * Optional. Provides key-value pairs for adding context to spans. Supports
   * literalValue (static) and fromHeaderValue (dynamic extraction).
   *
   * @param TracingConfigurationCustomSpanAttribute[] $customSpanAttributes
   */
  public function setCustomSpanAttributes($customSpanAttributes)
  {
    $this->customSpanAttributes = $customSpanAttributes;
  }
  /**
   * @return TracingConfigurationCustomSpanAttribute[]
   */
  public function getCustomSpanAttributes()
  {
    return $this->customSpanAttributes;
  }
  /**
   * Optional. Configures honoring a sampled bit in downstream traceparentID
   * headers.
   *
   * @param TracingConfigurationParentBasedSampling $parentBasedSampling
   */
  public function setParentBasedSampling(TracingConfigurationParentBasedSampling $parentBasedSampling)
  {
    $this->parentBasedSampling = $parentBasedSampling;
  }
  /**
   * @return TracingConfigurationParentBasedSampling
   */
  public function getParentBasedSampling()
  {
    return $this->parentBasedSampling;
  }
  /**
   * Optional. Specifies the tracing sampling rate. The sampling rate is a float
   * number in the interval [0, 1]. The sampling rate is applied to all requests
   * to the targeted resources. The default value is 0.0.
   *
   * @param float $samplingRate
   */
  public function setSamplingRate($samplingRate)
  {
    $this->samplingRate = $samplingRate;
  }
  /**
   * @return float
   */
  public function getSamplingRate()
  {
    return $this->samplingRate;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(TracingConfiguration::class, 'Google_Service_NetworkServices_TracingConfiguration');
