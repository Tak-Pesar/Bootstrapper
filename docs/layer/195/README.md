[Overview](../../README.md) / [Layers](../../layers.md) / Layer 195

# Layer 195

Compared with layer 194

* Date : 2024-12-04
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/51ddfbc340b5006362653bf1b2b5484be2ee06af/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 194](../../layer/194/README.md)
* Next : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/195/](https://tl.liveproto.dev/layer/195/)

## Methods `+11 ~1 -4`

### Added 11

```diff
+ bots.getAdminedBots#b0711d83 = Vector<User>;
+ bots.updateStarRefProgram#778b5ab3 flags:# bot:InputUser commission_permille:int duration_months:flags.0?int = StarRefProgram;
+ destroy_session#e7512126 session_id:long = DestroySessionRes;
+ messages.searchStickers#29b1c66a flags:# emojis:flags.0?true q:string emoticon:string lang_code:Vector<string> offset:int limit:int hash:long = messages.FoundStickers;
+ payments.connectStarRefBot#7ed5348a peer:InputPeer bot:InputUser = payments.ConnectedStarRefBots;
+ payments.editConnectedStarRefBot#e4fca4a3 flags:# revoked:flags.0?true peer:InputPeer link:string = payments.ConnectedStarRefBots;
+ payments.getConnectedStarRefBot#b7d998f0 peer:InputPeer bot:InputUser = payments.ConnectedStarRefBots;
+ payments.getConnectedStarRefBots#5869a553 flags:# peer:InputPeer offset_date:flags.2?int offset_link:flags.2?string limit:int = payments.ConnectedStarRefBots;
+ payments.getSuggestedStarRefBots#d6b48f7 flags:# order_by_revenue:flags.0?true order_by_date:flags.1?true peer:InputPeer offset:string limit:int = payments.SuggestedStarRefBots;
+ ping#7abe77ec ping_id:long = Pong;
+ req_pq#60469778 nonce:int128 = ResPQ;
```

[`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.updateStarRefProgram`](../../method/bots.updateStarRefProgram/README.md) , [`destroy_session`](../../method/destroy_session/README.md) , [`messages.searchStickers`](../../method/messages.searchStickers/README.md) , [`payments.connectStarRefBot`](../../method/payments.connectStarRefBot/README.md) , [`payments.editConnectedStarRefBot`](../../method/payments.editConnectedStarRefBot/README.md) , [`payments.getConnectedStarRefBot`](../../method/payments.getConnectedStarRefBot/README.md) , [`payments.getConnectedStarRefBots`](../../method/payments.getConnectedStarRefBots/README.md) , [`payments.getSuggestedStarRefBots`](../../method/payments.getSuggestedStarRefBots/README.md) , [`ping`](../../method/ping/README.md) , [`req_pq`](../../method/req_pq/README.md)

### Changed 1

```diff
- contacts.resolveUsername#f93ccba3 username:string = contacts.ResolvedPeer;
+ contacts.resolveUsername#725afbbc flags:# username:string referer:flags.0?string = contacts.ResolvedPeer;
```

[`contacts.resolveUsername`](../../method/contacts.resolveUsername/README.md)

### Removed 4

```diff
- http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
- invokeWithApnsSecretPrefix#0dae54f8 nonce:string secret:string = Error;
- invokeWithBusinessConnectionPrefix#dd289f8e connection_id:string = Error;
- invokeWithGooglePlayIntegrityPrefix#1df92984 nonce:string token:string = Error;
```

## Constructors `+14 ~5 -3`

### Added 14

```diff
+ connectedBotStarRef#19a13f71 flags:# revoked:flags.1?true url:string date:int bot_id:long commission_permille:int duration_months:flags.0?int participants:long revenue:long = ConnectedBotStarRef;
+ destroy_session_none#62d350c9 session_id:long = DestroySessionRes;
+ destroy_session_ok#e22045fc session_id:long = DestroySessionRes;
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
+ messages.foundStickers#82c9e290 flags:# next_offset:flags.0?int hash:long stickers:Vector<Document> = messages.FoundStickers;
+ messages.foundStickersNotModified#6010c534 flags:# next_offset:flags.0?int = messages.FoundStickers;
+ null#56730bcc = Null;
+ p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
+ p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
+ payments.connectedStarRefBots#98d5ea1d count:int connected_bots:Vector<ConnectedBotStarRef> users:Vector<User> = payments.ConnectedStarRefBots;
+ payments.suggestedStarRefBots#b4d5d859 flags:# count:int suggested_bots:Vector<StarRefProgram> users:Vector<User> next_offset:flags.0?string = payments.SuggestedStarRefBots;
+ server_DH_params_fail#79cb045d nonce:int128 server_nonce:int128 new_nonce_hash:int128 = Server_DH_Params;
+ starRefProgram#dd0c66f2 flags:# bot_id:long commission_permille:int duration_months:flags.0?int end_date:flags.1?int daily_revenue_per_user:flags.2?StarsAmount = StarRefProgram;
+ starsAmount#bbb6b4a3 amount:long nanos:int = StarsAmount;
```

[`connectedBotStarRef`](../../constructor/connectedBotStarRef/README.md) , [`destroy_session_none`](../../constructor/destroy_session_none/README.md) , [`destroy_session_ok`](../../constructor/destroy_session_ok/README.md) , [`http_wait`](../../constructor/http_wait/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.foundStickersNotModified`](../../constructor/messages.foundStickersNotModified/README.md) , [`null`](../../constructor/null/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md) , [`payments.connectedStarRefBots`](../../constructor/payments.connectedStarRefBots/README.md) , [`payments.suggestedStarRefBots`](../../constructor/payments.suggestedStarRefBots/README.md) , [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md) , [`starRefProgram`](../../constructor/starRefProgram/README.md) , [`starsAmount`](../../constructor/starsAmount/README.md)

### Changed 5

```diff
- payments.starsStatus#bbfa316c flags:# balance:long subscriptions:flags.1?Vector<StarsSubscription> subscriptions_next_offset:flags.2?string subscriptions_missing_balance:flags.4?long history:flags.3?Vector<StarsTransaction> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = payments.StarsStatus;
+ payments.starsStatus#6c9ce8ed flags:# balance:StarsAmount subscriptions:flags.1?Vector<StarsSubscription> subscriptions_next_offset:flags.2?string subscriptions_missing_balance:flags.4?long history:flags.3?Vector<StarsTransaction> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = payments.StarsStatus;
- starsRevenueStatus#79342946 flags:# withdrawal_enabled:flags.0?true current_balance:long available_balance:long overall_revenue:long next_withdrawal_at:flags.1?int = StarsRevenueStatus;
+ starsRevenueStatus#febe5491 flags:# withdrawal_enabled:flags.0?true current_balance:StarsAmount available_balance:StarsAmount overall_revenue:StarsAmount next_withdrawal_at:flags.1?int = StarsRevenueStatus;
- starsTransaction#35d4f276 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true reaction:flags.11?true id:string stars:long date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> subscription_period:flags.12?int giveaway_post_id:flags.13?int stargift:flags.14?StarGift floodskip_number:flags.15?int = StarsTransaction;
+ starsTransaction#64dfc926 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true reaction:flags.11?true id:string stars:StarsAmount date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> subscription_period:flags.12?int giveaway_post_id:flags.13?int stargift:flags.14?StarGift floodskip_number:flags.15?int starref_commission_permille:flags.16?int starref_peer:flags.17?Peer starref_amount:flags.17?StarsAmount = StarsTransaction;
- updateStarsBalance#fb85198 balance:long = Update;
+ updateStarsBalance#4e80a379 balance:StarsAmount = Update;
- userFull#1f58e369 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# sponsored_enabled:flags2.7?true can_view_revenue:flags2.9?true bot_can_manage_emoji_status:flags2.10?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage business_intro:flags2.4?BusinessIntro birthday:flags2.5?Birthday personal_channel_id:flags2.6?long personal_channel_message:flags2.6?int stargifts_count:flags2.8?int = UserFull;
+ userFull#979d2376 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# sponsored_enabled:flags2.7?true can_view_revenue:flags2.9?true bot_can_manage_emoji_status:flags2.10?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage business_intro:flags2.4?BusinessIntro birthday:flags2.5?Birthday personal_channel_id:flags2.6?long personal_channel_message:flags2.6?int stargifts_count:flags2.8?int starref_program:flags2.11?StarRefProgram = UserFull;
```

[`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) , [`starsRevenueStatus`](../../constructor/starsRevenueStatus/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`updateStarsBalance`](../../constructor/updateStarsBalance/README.md) , [`userFull`](../../constructor/userFull/README.md)

### Removed 3

```diff
- gzip_packed#3072cfa1 packed_data:string = GzipPacked;
- inputPeerPhotoFileLocationLegacy#27d69997 flags:# big:flags.0?true peer:InputPeer volume_id:long local_id:int = InputFileLocation;
- inputStickerSetThumbLegacy#dbaeae9 stickerset:InputStickerSet volume_id:long local_id:int = InputFileLocation;
```

## Types `+9 -1`

### Added 9

[`ConnectedBotStarRef`](../../type/ConnectedBotStarRef/README.md) , [`DestroySessionRes`](../../type/DestroySessionRes/README.md) , [`HttpWait`](../../type/HttpWait/README.md) , [`messages.FoundStickers`](../../type/messages.FoundStickers/README.md) , [`Null`](../../type/Null/README.md) , [`payments.ConnectedStarRefBots`](../../type/payments.ConnectedStarRefBots/README.md) , [`payments.SuggestedStarRefBots`](../../type/payments.SuggestedStarRefBots/README.md) , [`StarRefProgram`](../../type/StarRefProgram/README.md) , [`StarsAmount`](../../type/StarsAmount/README.md)

### Removed 1

`GzipPacked`
