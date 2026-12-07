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

class GoogleCloudDataplexV1EntryLinkTypeEntryConfigEntryTypeList extends \Google\Collection
{
  protected $collection_key = 'names';
  /**
   * Optional. The list of Entry Types. Must be non-empty on create, with a
   * maximum of 100 elements. Each referenced EntryType must be in global or in
   * the same location as the EntryLinkType. Updates are additive-only (existing
   * EntryTypes cannot be removed). The EntryTypes must be specified in the
   * format: "projects/{project_id_or_number}/locations/{location_id}/entryTypes
   * /{entry_type_id}".
   *
   * @var string[]
   */
  public $names;

  /**
   * Optional. The list of Entry Types. Must be non-empty on create, with a
   * maximum of 100 elements. Each referenced EntryType must be in global or in
   * the same location as the EntryLinkType. Updates are additive-only (existing
   * EntryTypes cannot be removed). The EntryTypes must be specified in the
   * format: "projects/{project_id_or_number}/locations/{location_id}/entryTypes
   * /{entry_type_id}".
   *
   * @param string[] $names
   */
  public function setNames($names)
  {
    $this->names = $names;
  }
  /**
   * @return string[]
   */
  public function getNames()
  {
    return $this->names;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1EntryLinkTypeEntryConfigEntryTypeList::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntryLinkTypeEntryConfigEntryTypeList');
