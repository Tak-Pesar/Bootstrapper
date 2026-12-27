[Overview](../../README.md) / [Layers](../../layers.md) / Layer 201

# Layer 201

Compared with layer 200

* Date : 2025-03-26
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/e3c3a685661a4c76be735c293efdb47c9e2d2361/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 200](../../layer/200/README.md)
* Next : [Layer 202](../../layer/202/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/201/](https://tl.liveproto.dev/layer/201/)

## Methods `+2 ~4 -1`

### Added 2

```diff
+ contacts.getSponsoredPeers#b6c8c393 q:string = contacts.SponsoredPeers;
+ payments.canPurchaseStore#4fdc5ea7 purpose:InputStorePaymentPurpose = Bool;
```

[`contacts.getSponsoredPeers`](../../method/contacts.getSponsoredPeers/README.md) , [`payments.canPurchaseStore`](../../method/payments.canPurchaseStore/README.md)

### Changed 4

```diff
- account.updateConnectedBot#43d8521d flags:# can_reply:flags.0?true deleted:flags.1?true bot:InputUser recipients:InputBusinessBotRecipients = Updates;
+ account.updateConnectedBot#66a08c7e flags:# deleted:flags.1?true rights:flags.0?BusinessBotRights bot:InputUser recipients:InputBusinessBotRecipients = Updates;
- messages.clickSponsoredMessage#f093465 flags:# media:flags.0?true fullscreen:flags.1?true peer:InputPeer random_id:bytes = Bool;
+ messages.clickSponsoredMessage#8235057e flags:# media:flags.0?true fullscreen:flags.1?true random_id:bytes = Bool;
- messages.reportSponsoredMessage#1af3dbb8 peer:InputPeer random_id:bytes option:bytes = channels.SponsoredMessageReportResult;
+ messages.reportSponsoredMessage#12cbf0c4 random_id:bytes option:bytes = channels.SponsoredMessageReportResult;
- messages.viewSponsoredMessage#673ad8f1 peer:InputPeer random_id:bytes = Bool;
+ messages.viewSponsoredMessage#269e3643 random_id:bytes = Bool;
```

[`account.updateConnectedBot`](../../method/account.updateConnectedBot/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md) , [`messages.reportSponsoredMessage`](../../method/messages.reportSponsoredMessage/README.md) , [`messages.viewSponsoredMessage`](../../method/messages.viewSponsoredMessage/README.md)

### Removed 1

```diff
- payments.canPurchasePremium#9fc19eb6 purpose:InputStorePaymentPurpose = Bool;
```

## Constructors `+10 ~4`

### Added 10

```diff
+ auth.sentCodePaymentRequired#d7cef980 store_product:string phone_code_hash:string = auth.SentCode;
+ businessBotRights#a0624cf7 flags:# reply:flags.0?true read_messages:flags.1?true delete_sent_messages:flags.2?true delete_received_messages:flags.3?true edit_name:flags.4?true edit_bio:flags.5?true edit_profile_photo:flags.6?true edit_username:flags.7?true view_gifts:flags.8?true sell_gifts:flags.9?true change_gift_settings:flags.10?true transfer_and_upgrade_gifts:flags.11?true transfer_stars:flags.12?true manage_stories:flags.13?true = BusinessBotRights;
+ contacts.sponsoredPeers#eb032884 peers:Vector<SponsoredPeer> chats:Vector<Chat> users:Vector<User> = contacts.SponsoredPeers;
+ contacts.sponsoredPeersEmpty#ea32b4b1 = contacts.SponsoredPeers;
+ disallowedGiftsSettings#71f276c4 flags:# disallow_unlimited_stargifts:flags.0?true disallow_limited_stargifts:flags.1?true disallow_unique_stargifts:flags.2?true disallow_premium_gifts:flags.3?true = DisallowedGiftsSettings;
+ inputStorePaymentAuthCode#9bb2636d flags:# restore:flags.0?true phone_number:string phone_code_hash:string currency:string amount:long = InputStorePaymentPurpose;
+ messageActionPaidMessagesPrice#bcd71419 stars:long = MessageAction;
+ messageActionPaidMessagesRefunded#ac1f1fcd count:int stars:long = MessageAction;
+ sponsoredPeer#c69708d3 flags:# random_id:bytes peer:Peer sponsor_info:flags.0?string additional_info:flags.1?string = SponsoredPeer;
+ updateSentPhoneCode#504aa18f sent_code:auth.SentCode = Update;
```

[`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md) , [`businessBotRights`](../../constructor/businessBotRights/README.md) , [`contacts.sponsoredPeers`](../../constructor/contacts.sponsoredPeers/README.md) , [`contacts.sponsoredPeersEmpty`](../../constructor/contacts.sponsoredPeersEmpty/README.md) , [`disallowedGiftsSettings`](../../constructor/disallowedGiftsSettings/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md) , [`messageActionPaidMessagesPrice`](../../constructor/messageActionPaidMessagesPrice/README.md) , [`messageActionPaidMessagesRefunded`](../../constructor/messageActionPaidMessagesRefunded/README.md) , [`sponsoredPeer`](../../constructor/sponsoredPeer/README.md) , [`updateSentPhoneCode`](../../constructor/updateSentPhoneCode/README.md)

### Changed 4

```diff
- botBusinessConnection#896433b4 flags:# can_reply:flags.0?true disabled:flags.1?true connection_id:string user_id:long dc_id:int date:int = BotBusinessConnection;
+ botBusinessConnection#8f34b2f5 flags:# disabled:flags.1?true connection_id:string user_id:long dc_id:int date:int rights:flags.2?BusinessBotRights = BotBusinessConnection;
- connectedBot#bd068601 flags:# can_reply:flags.0?true bot_id:long recipients:BusinessBotRecipients = ConnectedBot;
+ connectedBot#cd64636c flags:# bot_id:long recipients:BusinessBotRecipients rights:BusinessBotRights = ConnectedBot;
- globalPrivacySettings#c9d8df1c flags:# archive_and_mute_new_noncontact_peers:flags.0?true keep_archived_unmuted:flags.1?true keep_archived_folders:flags.2?true hide_read_marks:flags.3?true new_noncontact_peers_require_premium:flags.4?true noncontact_peers_paid_stars:flags.5?long = GlobalPrivacySettings;
+ globalPrivacySettings#fe41b34f flags:# archive_and_mute_new_noncontact_peers:flags.0?true keep_archived_unmuted:flags.1?true keep_archived_folders:flags.2?true hide_read_marks:flags.3?true new_noncontact_peers_require_premium:flags.4?true display_gifts_button:flags.7?true noncontact_peers_paid_stars:flags.5?long disallowed_gifts:flags.6?DisallowedGiftsSettings = GlobalPrivacySettings;
- userFull#d2234ea0 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# sponsored_enabled:flags2.7?true can_view_revenue:flags2.9?true bot_can_manage_emoji_status:flags2.10?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage business_intro:flags2.4?BusinessIntro birthday:flags2.5?Birthday personal_channel_id:flags2.6?long personal_channel_message:flags2.6?int stargifts_count:flags2.8?int starref_program:flags2.11?StarRefProgram bot_verification:flags2.12?BotVerification send_paid_messages_stars:flags2.14?long = UserFull;
+ userFull#99e78045 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# sponsored_enabled:flags2.7?true can_view_revenue:flags2.9?true bot_can_manage_emoji_status:flags2.10?true display_gifts_button:flags2.16?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage business_intro:flags2.4?BusinessIntro birthday:flags2.5?Birthday personal_channel_id:flags2.6?long personal_channel_message:flags2.6?int stargifts_count:flags2.8?int starref_program:flags2.11?StarRefProgram bot_verification:flags2.12?BotVerification send_paid_messages_stars:flags2.14?long disallowed_gifts:flags2.15?DisallowedGiftsSettings = UserFull;
```

[`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`connectedBot`](../../constructor/connectedBot/README.md) , [`globalPrivacySettings`](../../constructor/globalPrivacySettings/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Types `+4`

### Added 4

[`BusinessBotRights`](../../type/BusinessBotRights/README.md) , [`contacts.SponsoredPeers`](../../type/contacts.SponsoredPeers/README.md) , [`DisallowedGiftsSettings`](../../type/DisallowedGiftsSettings/README.md) , [`SponsoredPeer`](../../type/SponsoredPeer/README.md)
