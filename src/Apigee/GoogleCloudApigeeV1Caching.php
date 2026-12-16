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

class GoogleCloudApigeeV1Caching extends \Google\Model
{
  /**
   * Defaults to `SUBJECT_AND_AUDIENCE` for user-delegated archetypes and
   * `PER_PROVIDER_AND_SCOPE` otherwise.
   */
  public const KEY_STRATEGY_KEY_STRATEGY_UNSPECIFIED = 'KEY_STRATEGY_UNSPECIFIED';
  /**
   * One shared entry per AuthProvider, service account and scopes. Rejected for
   * user-delegated archetypes (`TOKEN_EXCHANGE`, `ENTRA_OBO`, and
   * `JWT_BEARER_ASSERTION` with `DYNAMIC_USER`): sharing one caller's delegated
   * credential across callers would leak it between users.
   */
  public const KEY_STRATEGY_PER_PROVIDER_AND_SCOPE = 'PER_PROVIDER_AND_SCOPE';
  /**
   * One entry per mapped subject, audience and scopes. Keyed per AuthProvider
   * and service account so credentials are never shared across callers.
   */
  public const KEY_STRATEGY_SUBJECT_AND_AUDIENCE = 'SUBJECT_AND_AUDIENCE';
  /**
   * Optional. How cache entries are keyed.
   *
   * @var string
   */
  public $keyStrategy;
  /**
   * Optional. Disables background refresh of credentials before they expire.
   * Defaults to false, so preemptive refresh is enabled.
   *
   * @var bool
   */
  public $preemptiveRefreshDisabled;
  /**
   * Optional. Machine-to-machine credentials: refresh at this percentage of
   * their lifetime. Unset applies the default 80.
   *
   * @var int
   */
  public $refreshThresholdPercent;
  /**
   * Optional. User-delegated credentials: refresh this long before they expire.
   * Defaults to 60s.
   *
   * @var string
   */
  public $ttlBuffer;

  /**
   * Optional. How cache entries are keyed.
   *
   * Accepted values: KEY_STRATEGY_UNSPECIFIED, PER_PROVIDER_AND_SCOPE,
   * SUBJECT_AND_AUDIENCE
   *
   * @param self::KEY_STRATEGY_* $keyStrategy
   */
  public function setKeyStrategy($keyStrategy)
  {
    $this->keyStrategy = $keyStrategy;
  }
  /**
   * @return self::KEY_STRATEGY_*
   */
  public function getKeyStrategy()
  {
    return $this->keyStrategy;
  }
  /**
   * Optional. Disables background refresh of credentials before they expire.
   * Defaults to false, so preemptive refresh is enabled.
   *
   * @param bool $preemptiveRefreshDisabled
   */
  public function setPreemptiveRefreshDisabled($preemptiveRefreshDisabled)
  {
    $this->preemptiveRefreshDisabled = $preemptiveRefreshDisabled;
  }
  /**
   * @return bool
   */
  public function getPreemptiveRefreshDisabled()
  {
    return $this->preemptiveRefreshDisabled;
  }
  /**
   * Optional. Machine-to-machine credentials: refresh at this percentage of
   * their lifetime. Unset applies the default 80.
   *
   * @param int $refreshThresholdPercent
   */
  public function setRefreshThresholdPercent($refreshThresholdPercent)
  {
    $this->refreshThresholdPercent = $refreshThresholdPercent;
  }
  /**
   * @return int
   */
  public function getRefreshThresholdPercent()
  {
    return $this->refreshThresholdPercent;
  }
  /**
   * Optional. User-delegated credentials: refresh this long before they expire.
   * Defaults to 60s.
   *
   * @param string $ttlBuffer
   */
  public function setTtlBuffer($ttlBuffer)
  {
    $this->ttlBuffer = $ttlBuffer;
  }
  /**
   * @return string
   */
  public function getTtlBuffer()
  {
    return $this->ttlBuffer;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1Caching::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Caching');
