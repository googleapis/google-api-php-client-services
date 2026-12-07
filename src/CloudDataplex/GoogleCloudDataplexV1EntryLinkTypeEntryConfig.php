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

class GoogleCloudDataplexV1EntryLinkTypeEntryConfig extends \Google\Model
{
  /**
   * Optional. If true, all Entry Types are allowed. Explicitly setting this to
   * false is not supported.
   *
   * @var bool
   */
  public $allowAllTypes;
  protected $allowedTypesType = GoogleCloudDataplexV1EntryLinkTypeEntryConfigEntryTypeList::class;
  protected $allowedTypesDataType = '';
  /**
   * Optional. Immutable. If set to true, source system read permission check is
   * skipped on the underlying source system resource represented by the Entry
   * when looking up EntryLinks.
   *
   * @var bool
   */
  public $disableAuthorizedRetrieval;
  /**
   * Optional. Immutable. If set to true, IAM permission validation on the
   * authorizing target is bypassed when creating an EntryLink.
   *
   * @var bool
   */
  public $disablePermissionCheck;

  /**
   * Optional. If true, all Entry Types are allowed. Explicitly setting this to
   * false is not supported.
   *
   * @param bool $allowAllTypes
   */
  public function setAllowAllTypes($allowAllTypes)
  {
    $this->allowAllTypes = $allowAllTypes;
  }
  /**
   * @return bool
   */
  public function getAllowAllTypes()
  {
    return $this->allowAllTypes;
  }
  /**
   * Optional. List of allowed Entry Types.
   *
   * @param GoogleCloudDataplexV1EntryLinkTypeEntryConfigEntryTypeList $allowedTypes
   */
  public function setAllowedTypes(GoogleCloudDataplexV1EntryLinkTypeEntryConfigEntryTypeList $allowedTypes)
  {
    $this->allowedTypes = $allowedTypes;
  }
  /**
   * @return GoogleCloudDataplexV1EntryLinkTypeEntryConfigEntryTypeList
   */
  public function getAllowedTypes()
  {
    return $this->allowedTypes;
  }
  /**
   * Optional. Immutable. If set to true, source system read permission check is
   * skipped on the underlying source system resource represented by the Entry
   * when looking up EntryLinks.
   *
   * @param bool $disableAuthorizedRetrieval
   */
  public function setDisableAuthorizedRetrieval($disableAuthorizedRetrieval)
  {
    $this->disableAuthorizedRetrieval = $disableAuthorizedRetrieval;
  }
  /**
   * @return bool
   */
  public function getDisableAuthorizedRetrieval()
  {
    return $this->disableAuthorizedRetrieval;
  }
  /**
   * Optional. Immutable. If set to true, IAM permission validation on the
   * authorizing target is bypassed when creating an EntryLink.
   *
   * @param bool $disablePermissionCheck
   */
  public function setDisablePermissionCheck($disablePermissionCheck)
  {
    $this->disablePermissionCheck = $disablePermissionCheck;
  }
  /**
   * @return bool
   */
  public function getDisablePermissionCheck()
  {
    return $this->disablePermissionCheck;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1EntryLinkTypeEntryConfig::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntryLinkTypeEntryConfig');
