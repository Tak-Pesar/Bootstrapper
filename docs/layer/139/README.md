[Overview](../../README.md) / [Layers](../../layers.md) / Layer 139

# Layer 139

Compared with layer 138

* Date : 2022-02-27
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/40ed4559c4e45774ba3e67943c24cd3e637b5b0f/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 138](../../layer/138/README.md)
* Next : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/139/](https://tl.liveproto.dev/layer/139/)

## Methods `+4 ~2`

### Added 4

```diff
+ contacts.resolvePhone#8af94344 phone:string = contacts.ResolvedPeer;
+ messages.searchSentMedia#107e31a0 q:string filter:MessagesFilter limit:int = messages.Messages;
+ phone.getGroupCallStreamChannels#1ab21940 call:InputGroupCall = phone.GroupCallStreamChannels;
+ phone.getGroupCallStreamRtmpUrl#deb3abbf peer:InputPeer revoke:Bool = phone.GroupCallStreamRtmpUrl;
```

[`contacts.resolvePhone`](../../method/contacts.resolvePhone/README.md) , [`messages.searchSentMedia`](../../method/messages.searchSentMedia/README.md) , [`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md) , [`phone.getGroupCallStreamRtmpUrl`](../../method/phone.getGroupCallStreamRtmpUrl/README.md)

### Changed 2

```diff
- phone.createGroupCall#48cdc6d8 flags:# peer:InputPeer random_id:int title:flags.0?string schedule_date:flags.1?int = Updates;
+ phone.createGroupCall#48cdc6d8 flags:# rtmp_stream:flags.2?true peer:InputPeer random_id:int title:flags.0?string schedule_date:flags.1?int = Updates;
- stickers.createStickerSet#9021ab67 flags:# masks:flags.0?true animated:flags.1?true user_id:InputUser title:string short_name:string thumb:flags.2?InputDocument stickers:Vector<InputStickerSetItem> software:flags.3?string = messages.StickerSet;
+ stickers.createStickerSet#9021ab67 flags:# masks:flags.0?true animated:flags.1?true videos:flags.4?true user_id:InputUser title:string short_name:string thumb:flags.2?InputDocument stickers:Vector<InputStickerSetItem> software:flags.3?string = messages.StickerSet;
```

[`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md)

## Constructors `+5 ~2`

### Added 5

```diff
+ groupCallStreamChannel#80eb48af channel:int scale:int last_timestamp_ms:long = GroupCallStreamChannel;
+ inputReportReasonIllegalDrugs#a8eb2be = ReportReason;
+ inputReportReasonPersonalDetails#9ec7863d = ReportReason;
+ phone.groupCallStreamChannels#d0e482b2 channels:Vector<GroupCallStreamChannel> = phone.GroupCallStreamChannels;
+ phone.groupCallStreamRtmpUrl#2dbf3432 url:string key:string = phone.GroupCallStreamRtmpUrl;
```

[`groupCallStreamChannel`](../../constructor/groupCallStreamChannel/README.md) , [`inputReportReasonIllegalDrugs`](../../constructor/inputReportReasonIllegalDrugs/README.md) , [`inputReportReasonPersonalDetails`](../../constructor/inputReportReasonPersonalDetails/README.md) , [`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md) , [`phone.groupCallStreamRtmpUrl`](../../constructor/phone.groupCallStreamRtmpUrl/README.md)

### Changed 2

```diff
- groupCall#d597650c flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true schedule_start_subscribed:flags.8?true can_start_video:flags.9?true record_video_active:flags.11?true id:long access_hash:long participants_count:int title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int schedule_date:flags.7?int unmuted_video_count:flags.10?int unmuted_video_limit:int version:int = GroupCall;
+ groupCall#d597650c flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true schedule_start_subscribed:flags.8?true can_start_video:flags.9?true record_video_active:flags.11?true rtmp_stream:flags.12?true listeners_hidden:flags.13?true id:long access_hash:long participants_count:int title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int schedule_date:flags.7?int unmuted_video_count:flags.10?int unmuted_video_limit:int version:int = GroupCall;
- stickerSet#d7df217a flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true gifs:flags.6?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int count:int hash:int = StickerSet;
+ stickerSet#d7df217a flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true videos:flags.6?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int count:int hash:int = StickerSet;
```

[`groupCall`](../../constructor/groupCall/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md)

## Types `+3`

### Added 3

[`GroupCallStreamChannel`](../../type/GroupCallStreamChannel/README.md) , [`phone.GroupCallStreamChannels`](../../type/phone.GroupCallStreamChannels/README.md) , [`phone.GroupCallStreamRtmpUrl`](../../type/phone.GroupCallStreamRtmpUrl/README.md)
