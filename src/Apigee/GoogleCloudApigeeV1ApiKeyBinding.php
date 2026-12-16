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

namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiKeyBinding extends \Google\Model
{
  /**
   * Not specified. Rejected.
   */
  public const TARGET_FIELD_TARGET_FIELD_UNSPECIFIED = 'TARGET_FIELD_UNSPECIFIED';
  /**
   * The app's `consumerKey` (Developer App or AppGroup app).
   */
  public const TARGET_FIELD_APIGEE_CONSUMER_KEY = 'APIGEE_CONSUMER_KEY';
  /**
   * Optional. If true, loads the app and its approved API Products into the
   * request context.
   *
   * @var bool
   */
  public $contextHydrationEnabled;
  /**
   * Optional. Top-level claim name to read. If unset (recommended), the value
   * mapped by `claim_mappings.client_id` is used.
   *
   * @var string
   */
  public $sourceClaim;
  /**
   * Required. The Apigee field to match.
   *
   * @var string
   */
  public $targetField;

  /**
   * Optional. If true, loads the app and its approved API Products into the
   * request context.
   *
   * @param bool $contextHydrationEnabled
   */
  public function setContextHydrationEnabled($contextHydrationEnabled)
  {
    $this->contextHydrationEnabled = $contextHydrationEnabled;
  }
  /**
   * @return bool
   */
  public function getContextHydrationEnabled()
  {
    return $this->contextHydrationEnabled;
  }
  /**
   * Optional. Top-level claim name to read. If unset (recommended), the value
   * mapped by `claim_mappings.client_id` is used.
   *
   * @param string $sourceClaim
   */
  public function setSourceClaim($sourceClaim)
  {
    $this->sourceClaim = $sourceClaim;
  }
  /**
   * @return string
   */
  public function getSourceClaim()
  {
    return $this->sourceClaim;
  }
  /**
   * Required. The Apigee field to match.
   *
   * Accepted values: TARGET_FIELD_UNSPECIFIED, APIGEE_CONSUMER_KEY
   *
   * @param self::TARGET_FIELD_* $targetField
   */
  public function setTargetField($targetField)
  {
    $this->targetField = $targetField;
  }
  /**
   * @return self::TARGET_FIELD_*
   */
  public function getTargetField()
  {
    return $this->targetField;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1ApiKeyBinding::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiKeyBinding');
