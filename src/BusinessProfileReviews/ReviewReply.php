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

namespace Google\Service\BusinessProfileReviews;

class ReviewReply extends \Google\Model
{
  /**
   * Represents an unspecified policy violation.
   */
  public const POLICY_VIOLATION_POLICY_VIOLATION_UNSPECIFIED = 'POLICY_VIOLATION_UNSPECIFIED';
  /**
   * A Google Account associated with this Business Profile has been placed
   * under restriction, resulting in the suspension of the Business Profile.
   */
  public const POLICY_VIOLATION_ACCOUNT_RESTRICTED_AND_SUSPENDED = 'ACCOUNT_RESTRICTED_AND_SUSPENDED';
  /**
   * A Google Account associated with this Business Profile has been placed
   * under restriction, causing edits to be rejected. Unlike
   * ACCOUNT_RESTRICTED_AND_SUSPENDED, the Business Profile itself remains
   * active and is not suspended.
   */
  public const POLICY_VIOLATION_ACCOUNT_RESTRICTED_AND_EDIT_REJECTED = 'ACCOUNT_RESTRICTED_AND_EDIT_REJECTED';
  /**
   * A Google Account associated with this Business Profile is not in good
   * standing. Business Profiles associated with that account have been
   * suspended.
   */
  public const POLICY_VIOLATION_ASSOCIATED_ACCOUNT_SUSPENDED = 'ASSOCIATED_ACCOUNT_SUSPENDED';
  /**
   * Your business is not eligible for a Business Profile.
   */
  public const POLICY_VIOLATION_BUSINESS_INELIGIBLE = 'BUSINESS_INELIGIBLE';
  /**
   * Another Google Account has claimed this Business Profile. You can no longer
   * manage this profile.
   */
  public const POLICY_VIOLATION_OWNERSHIP_REVOKED = 'OWNERSHIP_REVOKED';
  /**
   * This Business Profile has been suspended.
   */
  public const POLICY_VIOLATION_LOCATION_SUSPENDED = 'LOCATION_SUSPENDED';
  /**
   * This Business Profile has been disabled.
   */
  public const POLICY_VIOLATION_LOCATION_DISABLED = 'LOCATION_DISABLED';
  /**
   * This Business Profile is not verified.
   */
  public const POLICY_VIOLATION_LOCATION_VERIFICATION_REQUIRED = 'LOCATION_VERIFICATION_REQUIRED';
  /**
   * Your Business Profile has been suspended because your business address
   * can't be a PO box.
   */
  public const POLICY_VIOLATION_PO_BOX = 'PO_BOX';
  /**
   * Business Profiles associated with your Payments profile have been
   * suspended.
   */
  public const POLICY_VIOLATION_GOOGLE_PAY_SUSPENSION = 'GOOGLE_PAY_SUSPENSION';
  /**
   * This Business Profile is currently restricted from receiving public
   * updates. Google has turned editing for this location to prevent policy-
   * violating content.
   */
  public const POLICY_VIOLATION_EDITING_RESTRICTION = 'EDITING_RESTRICTION';
  /**
   * Your business category can't edit business hours.
   */
  public const POLICY_VIOLATION_ILLEGAL_BUSINESS_HOURS_EDIT = 'ILLEGAL_BUSINESS_HOURS_EDIT';
  /**
   * Content that violates our policy on fake engagement isn't allowed. Fake
   * engagement includes incentivized content, content intended to manipulate a
   * place's rating, and other content that doesn't represent a genuine
   * experience.
   */
  public const POLICY_VIOLATION_FAKE_ENGAGEMENT = 'FAKE_ENGAGEMENT';
  /**
   * Content that violates our policy on adult-themed content isn't allowed.
   * Adult themes include both non-explicit sexual content and other adult
   * content.
   */
  public const POLICY_VIOLATION_ADULT_THEMED = 'ADULT_THEMED';
  /**
   * Content that violates our policy on sexually explicit content isn't
   * allowed. Sexually explicit content includes genital nudity or depictions or
   * descriptions of sexual acts.
   */
  public const POLICY_VIOLATION_SEXUALLY_EXPLICIT = 'SEXUALLY_EXPLICIT';
  /**
   * Content that violates our policy on advertising or solicitation isn't
   * allowed. Advertising and solicitation includes promotional or commercial
   * content, or content posted in exchange for benefits.
   */
  public const POLICY_VIOLATION_ADVERTISING_AND_SOLICITATION = 'ADVERTISING_AND_SOLICITATION';
  /**
   * Content that violates our policy on dangerous content isn't allowed.
   * Dangerous content promotes, facilitates, or encourages harmful acts.
   */
  public const POLICY_VIOLATION_DANGEROUS = 'DANGEROUS';
  /**
   * Content that violates our policy on unclear or repetitive content isn't
   * allowed. Unclear or repetitive content dilutes useful information others
   * can find on Google.
   */
  public const POLICY_VIOLATION_GIBBERISH_AND_REPETITIVE = 'GIBBERISH_AND_REPETITIVE';
  /**
   * Content that violates our policy on repetitive content isn't allowed.
   * Repetitive content includes identical or similar content added multiple
   * times by one or more accounts.
   */
  public const POLICY_VIOLATION_REPETITIVE = 'REPETITIVE';
  /**
   * Content that violates our policy on unclear content isn't allowed. Unclear
   * content includes random characters or other content that lacks meaning.
   */
  public const POLICY_VIOLATION_UNCLEAR = 'UNCLEAR';
  /**
   * Content that violates our policy on illegal content isn't allowed.
   */
  public const POLICY_VIOLATION_ILLEGAL = 'ILLEGAL';
  /**
   * Content that violates our policy on off-topic content isn't allowed. Off-
   * topic content includes general, political, or social commentary, and
   * personal rants.
   */
  public const POLICY_VIOLATION_OFF_TOPIC = 'OFF_TOPIC';
  /**
   * Content that violates our policy on offensive content isn't allowed.
   * Offensive content may reasonably cause another to experience extreme anger,
   * insult, or disrespect.
   */
  public const POLICY_VIOLATION_OFFENSIVE = 'OFFENSIVE';
  /**
   * Content that violates our policy on violence and gore isn't allowed.
   * Violence and gore includes content involving people or animals that is
   * extreme and depicts realistic acts of violence, blood, body parts, or
   * viscera.
   */
  public const POLICY_VIOLATION_VIOLENCE_AND_GORE = 'VIOLENCE_AND_GORE';
  /**
   * Content that violates our policy on child safety isn't allowed. This
   * includes subject matter that puts children at risk, exploits or abuses
   * children, or uses Google services to endanger children.
   */
  public const POLICY_VIOLATION_CHILD_SAFETY = 'CHILD_SAFETY';
  /**
   * Content that violates our policy on harassment isn't allowed. This includes
   * content that bullies, threatens, sexualizes, or causes a person to fear for
   * their safety.
   */
  public const POLICY_VIOLATION_HARASSMENT = 'HARASSMENT';
  /**
   * Content that violates our policy on hate speech isn't allowed. Hate speech
   * includes promoting or condoning violence, discrimination, disparagement, or
   * inciting hatred based on a protected characteristic or other
   * characteristics associated with systemic discrimination or marginalization.
   */
  public const POLICY_VIOLATION_HATE_SPEECH = 'HATE_SPEECH';
  /**
   * Content that violates our policy on impersonation isn't allowed.
   * Impersonation includes assuming a false identity in order to mislead others
   * or gain improper benefits.
   */
  public const POLICY_VIOLATION_IMPERSONATION = 'IMPERSONATION';
  /**
   * Content that violates our policy on misinformation isn't allowed.
   * Misinformation includes false or inaccurate information that may cause
   * significant harm to individuals, businesses, or society.
   */
  public const POLICY_VIOLATION_MISINFORMATION = 'MISINFORMATION';
  /**
   * Content that violates our policy on misrepresentation isn't allowed.
   * Misrepresentation includes misleading representations or omissions for the
   * purpose of gaining improper benefit.
   */
  public const POLICY_VIOLATION_MISREPRESENTATION = 'MISREPRESENTATION';
  /**
   * Content that violates our policy on obscenity or profanity isn't allowed.
   * Obscenity and profanity includes words or gestures that are locally
   * considered socially offensive or vulgar.
   */
  public const POLICY_VIOLATION_OBSCENITY_AND_PROFANITY = 'OBSCENITY_AND_PROFANITY';
  /**
   * Content that violates our policy on personal information isn't allowed.
   * Personal information includes private or confidential information, such as
   * credit card details, medical records, or government-issued identification,
   * whether yours or someone else's.
   */
  public const POLICY_VIOLATION_PERSONAL_INFO = 'PERSONAL_INFO';
  /**
   * Content that violates our policy on regulated goods and services isn't
   * allowed. This includes featuring calls to action or offers for the sale of
   * products or services that are subject to local legal regulations.
   */
  public const POLICY_VIOLATION_REGULATED_GOODS_AND_SERVICES = 'REGULATED_GOODS_AND_SERVICES';
  /**
   * Content that violates our policies on abusive or low quality content isn't
   * allowed.
   */
  public const POLICY_VIOLATION_GENERIC_VANDALISM = 'GENERIC_VANDALISM';
  /**
   * Content that violates our policies on deceptive content and behavior isn't
   * allowed. Deceptive content intentionally misleads or deceives others.
   */
  public const POLICY_VIOLATION_GENERIC_FRAUD = 'GENERIC_FRAUD';
  /**
   * Content that doesn't follow our photo and video criteria isn't allowed.
   */
  public const POLICY_VIOLATION_PHOTOS_AND_VIDEOS_CRITERIA = 'PHOTOS_AND_VIDEOS_CRITERIA';
  /**
   * An error occurred while processing your content.
   */
  public const POLICY_VIOLATION_MODERATION_ERROR = 'MODERATION_ERROR';
  /**
   * Content that violates the Maps User Contributed Content privacy policy
   * isn't allowed.
   */
  public const POLICY_VIOLATION_PRIVACY = 'PRIVACY';
  /**
   * Your content violates our policies and isn't allowed.
   */
  public const POLICY_VIOLATION_GENERIC_VIOLATION = 'GENERIC_VIOLATION';
  /**
   * Content that violates our policies on low quality content isn't allowed.
   */
  public const POLICY_VIOLATION_GENERIC_QUALITY = 'GENERIC_QUALITY';
  /**
   * The change made by you is very different from the business created. This
   * violates our policy.
   */
  public const POLICY_VIOLATION_IDENTITY_CHANGE = 'IDENTITY_CHANGE';
  /**
   * Indicates the physical geographic location (address or latitude/longitude)
   * of the business has changed significantly since the profile was created.
   */
  public const POLICY_VIOLATION_GEOGRAPHIC_LOCATION_CHANGE = 'GEOGRAPHIC_LOCATION_CHANGE';
  /**
   * Indicates that the state is unspecified.
   */
  public const REVIEW_REPLY_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * Indicates that the reply is pending moderation.
   */
  public const REVIEW_REPLY_STATE_PENDING = 'PENDING';
  /**
   * Indicates that the reply was rejected.
   */
  public const REVIEW_REPLY_STATE_REJECTED = 'REJECTED';
  /**
   * Indicates that the reply was approved.
   */
  public const REVIEW_REPLY_STATE_APPROVED = 'APPROVED';
  /**
   * Required. The body of the reply as plain text with markups in its original
   * language.
   *
   * @var string
   */
  public $comment;
  /**
   * Identifier. The resource name of the review reply. Format:
   * locations/{location}/reviews/{review}/reply
   *
   * @var string
   */
  public $name;
  /**
   * Output only. The policy violation that resulted in rejection. Only
   * populated if review_reply_state is REJECTED.
   *
   * @var string
   */
  public $policyViolation;
  /**
   * Output only. The state of the review reply.
   *
   * @var string
   */
  public $reviewReplyState;
  /**
   * Output only. The timestamp for when the reply was last modified.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Required. The body of the reply as plain text with markups in its original
   * language.
   *
   * @param string $comment
   */
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  /**
   * @return string
   */
  public function getComment()
  {
    return $this->comment;
  }
  /**
   * Identifier. The resource name of the review reply. Format:
   * locations/{location}/reviews/{review}/reply
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Output only. The policy violation that resulted in rejection. Only
   * populated if review_reply_state is REJECTED.
   *
   * Accepted values: POLICY_VIOLATION_UNSPECIFIED,
   * ACCOUNT_RESTRICTED_AND_SUSPENDED, ACCOUNT_RESTRICTED_AND_EDIT_REJECTED,
   * ASSOCIATED_ACCOUNT_SUSPENDED, BUSINESS_INELIGIBLE, OWNERSHIP_REVOKED,
   * LOCATION_SUSPENDED, LOCATION_DISABLED, LOCATION_VERIFICATION_REQUIRED,
   * PO_BOX, GOOGLE_PAY_SUSPENSION, EDITING_RESTRICTION,
   * ILLEGAL_BUSINESS_HOURS_EDIT, FAKE_ENGAGEMENT, ADULT_THEMED,
   * SEXUALLY_EXPLICIT, ADVERTISING_AND_SOLICITATION, DANGEROUS,
   * GIBBERISH_AND_REPETITIVE, REPETITIVE, UNCLEAR, ILLEGAL, OFF_TOPIC,
   * OFFENSIVE, VIOLENCE_AND_GORE, CHILD_SAFETY, HARASSMENT, HATE_SPEECH,
   * IMPERSONATION, MISINFORMATION, MISREPRESENTATION, OBSCENITY_AND_PROFANITY,
   * PERSONAL_INFO, REGULATED_GOODS_AND_SERVICES, GENERIC_VANDALISM,
   * GENERIC_FRAUD, PHOTOS_AND_VIDEOS_CRITERIA, MODERATION_ERROR, PRIVACY,
   * GENERIC_VIOLATION, GENERIC_QUALITY, IDENTITY_CHANGE,
   * GEOGRAPHIC_LOCATION_CHANGE
   *
   * @param self::POLICY_VIOLATION_* $policyViolation
   */
  public function setPolicyViolation($policyViolation)
  {
    $this->policyViolation = $policyViolation;
  }
  /**
   * @return self::POLICY_VIOLATION_*
   */
  public function getPolicyViolation()
  {
    return $this->policyViolation;
  }
  /**
   * Output only. The state of the review reply.
   *
   * Accepted values: STATE_UNSPECIFIED, PENDING, REJECTED, APPROVED
   *
   * @param self::REVIEW_REPLY_STATE_* $reviewReplyState
   */
  public function setReviewReplyState($reviewReplyState)
  {
    $this->reviewReplyState = $reviewReplyState;
  }
  /**
   * @return self::REVIEW_REPLY_STATE_*
   */
  public function getReviewReplyState()
  {
    return $this->reviewReplyState;
  }
  /**
   * Output only. The timestamp for when the reply was last modified.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ReviewReply::class, 'Google_Service_BusinessProfileReviews_ReviewReply');
