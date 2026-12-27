[Overview](../../README.md) / [Layers](../../layers.md) / Layer 199

# Layer 199

Compared with layer 198

* Date : 2025-02-12
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/f9abef9e0538e54fcf11e981726f7da6bfefcf2e/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 198](../../layer/198/README.md)
* Next : [Layer 200](../../layer/200/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/199/](https://tl.liveproto.dev/layer/199/)

## Methods `+1 ~3`

### Added 1

```diff
+ invokeWithReCaptcha#adbb0f94 {X:Type} token:string query:!X = X;
```

[`invokeWithReCaptcha`](../../method/invokeWithReCaptcha/README.md)

### Changed 3

```diff
- channels.getSendAs#dc770ee peer:InputPeer = channels.SendAsPeers;
+ channels.getSendAs#e785a43f flags:# for_paid_reactions:flags.0?true peer:InputPeer = channels.SendAsPeers;
- messages.sendPaidReaction#9dd6a67b flags:# peer:InputPeer msg_id:int count:int random_id:long private:flags.0?Bool = Updates;
+ messages.sendPaidReaction#58bbcb50 flags:# peer:InputPeer msg_id:int count:int random_id:long private:flags.0?PaidReactionPrivacy = Updates;
- messages.togglePaidReactionPrivacy#849ad397 peer:InputPeer msg_id:int private:Bool = Bool;
+ messages.togglePaidReactionPrivacy#435885b5 peer:InputPeer msg_id:int private:PaidReactionPrivacy = Bool;
```

[`channels.getSendAs`](../../method/channels.getSendAs/README.md) , [`messages.sendPaidReaction`](../../method/messages.sendPaidReaction/README.md) , [`messages.togglePaidReactionPrivacy`](../../method/messages.togglePaidReactionPrivacy/README.md)

## Constructors `+3 ~2`

### Added 3

```diff
+ paidReactionPrivacyAnonymous#1f0c1ad9 = PaidReactionPrivacy;
+ paidReactionPrivacyDefault#206ad49e = PaidReactionPrivacy;
+ paidReactionPrivacyPeer#dc6cfcf0 peer:InputPeer = PaidReactionPrivacy;
```

[`paidReactionPrivacyAnonymous`](../../constructor/paidReactionPrivacyAnonymous/README.md) , [`paidReactionPrivacyDefault`](../../constructor/paidReactionPrivacyDefault/README.md) , [`paidReactionPrivacyPeer`](../../constructor/paidReactionPrivacyPeer/README.md)

### Changed 2

```diff
- starGiftUnique#f2fe7e4a flags:# id:long title:string slug:string num:int owner_id:flags.0?Peer owner_name:flags.1?string owner_address:flags.2?string attributes:Vector<StarGiftAttribute> availability_issued:int availability_total:int = StarGift;
+ starGiftUnique#5c62d151 flags:# id:long title:string slug:string num:int owner_id:flags.0?Peer owner_name:flags.1?string owner_address:flags.2?string attributes:Vector<StarGiftAttribute> availability_issued:int availability_total:int gift_address:flags.3?string = StarGift;
- updatePaidReactionPrivacy#51ca7aec private:Bool = Update;
+ updatePaidReactionPrivacy#8b725fce private:PaidReactionPrivacy = Update;
```

[`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`updatePaidReactionPrivacy`](../../constructor/updatePaidReactionPrivacy/README.md)

## Types `+1`

### Added 1

[`PaidReactionPrivacy`](../../type/PaidReactionPrivacy/README.md)
