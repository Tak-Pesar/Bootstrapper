[Overview](../../README.md) / [Layers](../../layers.md) / Layer 179

# Layer 179

Compared with layer 178

* Date : 2024-05-01
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/bb6fd4bc4dbe36f3988d0baf5a60a32893d874f1/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 178](../../layer/178/README.md)
* Next : [Layer 180](../../layer/180/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/179/](https://tl.liveproto.dev/layer/179/)

## Methods `+2`

### Added 2

```diff
+ auth.reportMissingCode#cb9deff6 phone_number:string phone_code_hash:string mnc:string = Bool;
+ messages.getEmojiStickerGroups#1dd840f5 hash:int = messages.EmojiGroups;
```

[`auth.reportMissingCode`](../../method/auth.reportMissingCode/README.md) , [`messages.getEmojiStickerGroups`](../../method/messages.getEmojiStickerGroups/README.md)

## Constructors `+5 ~3`

### Added 5

```diff
+ auth.sentCodeTypeSmsPhrase#b37794af flags:# beginning:flags.0?string = auth.SentCodeType;
+ auth.sentCodeTypeSmsWord#a416ac81 flags:# beginning:flags.0?string = auth.SentCodeType;
+ broadcastRevenueBalances#8438f1c6 current_balance:long available_balance:long overall_revenue:long = BroadcastRevenueBalances;
+ emojiGroupGreeting#80d26cc7 title:string icon_emoji_id:long emoticons:Vector<string> = EmojiGroup;
+ emojiGroupPremium#93bcf34 title:string icon_emoji_id:long = EmojiGroup;
```

[`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`emojiGroupGreeting`](../../constructor/emojiGroupGreeting/README.md) , [`emojiGroupPremium`](../../constructor/emojiGroupPremium/README.md)

### Changed 3

```diff
- poll#86e18161 id:long flags:# closed:flags.0?true public_voters:flags.1?true multiple_choice:flags.2?true quiz:flags.3?true question:string answers:Vector<PollAnswer> close_period:flags.4?int close_date:flags.5?int = Poll;
+ poll#58747131 id:long flags:# closed:flags.0?true public_voters:flags.1?true multiple_choice:flags.2?true quiz:flags.3?true question:TextWithEntities answers:Vector<PollAnswer> close_period:flags.4?int close_date:flags.5?int = Poll;
- pollAnswer#6ca9c2e9 text:string option:bytes = PollAnswer;
+ pollAnswer#ff16e2ca text:TextWithEntities option:bytes = PollAnswer;
- stats.broadcastRevenueStats#d07b4bad top_hours_graph:StatsGraph revenue_graph:StatsGraph current_balance:long available_balance:long overall_revenue:long usd_rate:double = stats.BroadcastRevenueStats;
+ stats.broadcastRevenueStats#5407e297 top_hours_graph:StatsGraph revenue_graph:StatsGraph balances:BroadcastRevenueBalances usd_rate:double = stats.BroadcastRevenueStats;
```

[`poll`](../../constructor/poll/README.md) , [`pollAnswer`](../../constructor/pollAnswer/README.md)

## Types `+1`

### Added 1

`BroadcastRevenueBalances`
