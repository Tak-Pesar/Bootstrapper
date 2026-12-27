[Overview](../../README.md) / [Layers](../../layers.md) / Layer 189

# Layer 189

Compared with layer 188

* Date : 2024-10-04
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/00215622cc83f3f92edf0ba2fb9317f060b5103e/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 188](../../layer/188/README.md)
* Next : [Layer 190](../../layer/190/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/189/](https://tl.liveproto.dev/layer/189/)

## Methods `+4 ~3`

### Added 4

```diff
+ payments.convertStarGift#421e027 user_id:InputUser msg_id:int = Bool;
+ payments.getStarGifts#c4563590 hash:int = payments.StarGifts;
+ payments.getUserStarGifts#5e72c7e1 user_id:InputUser offset:string limit:int = payments.UserStarGifts;
+ payments.saveStarGift#87acf08e flags:# unsave:flags.0?true user_id:InputUser msg_id:int = Bool;
```

[`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md)

### Changed 3

```diff
- messages.report#8953ab4e peer:InputPeer id:Vector<int> reason:ReportReason message:string = Bool;
+ messages.report#fc78af9b peer:InputPeer id:Vector<int> option:bytes message:string = ReportResult;
- payments.sendStarsForm#2bb731d flags:# form_id:long invoice:InputInvoice = payments.PaymentResult;
+ payments.sendStarsForm#7998c914 form_id:long invoice:InputInvoice = payments.PaymentResult;
- stories.report#1923fa8c peer:InputPeer id:Vector<int> reason:ReportReason message:string = Bool;
+ stories.report#19d8eb45 peer:InputPeer id:Vector<int> option:bytes message:string = ReportResult;
```

[`messages.report`](../../method/messages.report/README.md) , [`payments.sendStarsForm`](../../method/payments.sendStarsForm/README.md) , [`stories.report`](../../method/stories.report/README.md)

## Constructors `+12 ~2`

### Added 12

```diff
+ inputInvoiceStarGift#25d8c1d8 flags:# hide_name:flags.0?true user_id:InputUser gift_id:long message:flags.1?TextWithEntities = InputInvoice;
+ messageActionStarGift#9bb3ef44 flags:# name_hidden:flags.0?true saved:flags.2?true converted:flags.3?true gift:StarGift message:flags.1?TextWithEntities convert_stars:long = MessageAction;
+ messageReportOption#7903e3d9 text:string option:bytes = MessageReportOption;
+ payments.paymentFormStarGift#b425cfe1 form_id:long invoice:Invoice = payments.PaymentForm;
+ payments.starGifts#901689ea hash:int gifts:Vector<StarGift> = payments.StarGifts;
+ payments.starGiftsNotModified#a388a368 = payments.StarGifts;
+ payments.userStarGifts#6b65b517 flags:# count:int gifts:Vector<UserStarGift> next_offset:flags.0?string users:Vector<User> = payments.UserStarGifts;
+ reportResultAddComment#6f09ac31 flags:# optional:flags.0?true option:bytes = ReportResult;
+ reportResultChooseOption#f0e4e0b6 title:string options:Vector<MessageReportOption> = ReportResult;
+ reportResultReported#8db33c4b = ReportResult;
+ starGift#aea174ee flags:# limited:flags.0?true id:long sticker:Document stars:long availability_remains:flags.0?int availability_total:flags.0?int convert_stars:long = StarGift;
+ userStarGift#eea49a6e flags:# name_hidden:flags.0?true unsaved:flags.5?true from_id:flags.1?long date:int gift:StarGift message:flags.2?TextWithEntities msg_id:flags.3?int convert_stars:flags.4?long = UserStarGift;
```

[`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`messageActionStarGift`](../../constructor/messageActionStarGift/README.md) , [`messageReportOption`](../../constructor/messageReportOption/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.starGiftsNotModified`](../../constructor/payments.starGiftsNotModified/README.md) , [`reportResultAddComment`](../../constructor/reportResultAddComment/README.md) , [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md) , [`starGift`](../../constructor/starGift/README.md)

### Changed 2

```diff
- starsTransaction#ee7522d5 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true reaction:flags.11?true id:string stars:long date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> subscription_period:flags.12?int giveaway_post_id:flags.13?int = StarsTransaction;
+ starsTransaction#a9ee4c2 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true reaction:flags.11?true id:string stars:long date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> subscription_period:flags.12?int giveaway_post_id:flags.13?int stargift:flags.14?StarGift = StarsTransaction;
- userFull#cc997720 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# sponsored_enabled:flags2.7?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage business_intro:flags2.4?BusinessIntro birthday:flags2.5?Birthday personal_channel_id:flags2.6?long personal_channel_message:flags2.6?int = UserFull;
+ userFull#1f58e369 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# sponsored_enabled:flags2.7?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage business_intro:flags2.4?BusinessIntro birthday:flags2.5?Birthday personal_channel_id:flags2.6?long personal_channel_message:flags2.6?int stargifts_count:flags2.8?int = UserFull;
```

[`starsTransaction`](../../constructor/starsTransaction/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Types `+6`

### Added 6

`payments.UserStarGifts` , `UserStarGift`

[`MessageReportOption`](../../type/MessageReportOption/README.md) , [`payments.StarGifts`](../../type/payments.StarGifts/README.md) , [`ReportResult`](../../type/ReportResult/README.md) , [`StarGift`](../../type/StarGift/README.md)
