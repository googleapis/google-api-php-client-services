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

class GoogleCloudDataplexV1ResourceState extends \Google\Model
{
  protected $entryType = GoogleCloudDataplexV1Entry::class;
  protected $entryDataType = '';
  protected $entryGroupType = GoogleCloudDataplexV1EntryGroup::class;
  protected $entryGroupDataType = '';
  protected $entryLinkType = GoogleCloudDataplexV1EntryLink::class;
  protected $entryLinkDataType = '';

  /**
   * Output only. The state of the Entry.
   *
   * @param GoogleCloudDataplexV1Entry $entry
   */
  public function setEntry(GoogleCloudDataplexV1Entry $entry)
  {
    $this->entry = $entry;
  }
  /**
   * @return GoogleCloudDataplexV1Entry
   */
  public function getEntry()
  {
    return $this->entry;
  }
  /**
   * Output only. The state of the EntryGroup.
   *
   * @param GoogleCloudDataplexV1EntryGroup $entryGroup
   */
  public function setEntryGroup(GoogleCloudDataplexV1EntryGroup $entryGroup)
  {
    $this->entryGroup = $entryGroup;
  }
  /**
   * @return GoogleCloudDataplexV1EntryGroup
   */
  public function getEntryGroup()
  {
    return $this->entryGroup;
  }
  /**
   * Output only. The state of the EntryLink.
   *
   * @param GoogleCloudDataplexV1EntryLink $entryLink
   */
  public function setEntryLink(GoogleCloudDataplexV1EntryLink $entryLink)
  {
    $this->entryLink = $entryLink;
  }
  /**
   * @return GoogleCloudDataplexV1EntryLink
   */
  public function getEntryLink()
  {
    return $this->entryLink;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1ResourceState::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ResourceState');
