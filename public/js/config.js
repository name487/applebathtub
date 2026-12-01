/* Company details and categories are in includes/config.php */

/* Massage packages, transcribed from the catalogue series charts */
(function () {
  var panel = 'Bathtub with front/side panel', whirl = 'Whirlpool massage', over = 'Brass overflow set', head = 'Headrest pillow',
    pneu = 'Pneumatic controller', spine = 'Spinal massage', faucet = 'Brass faucet with mixer and hand shower', fm = 'Digital controller with FM radio',
    ozone = 'Ozoniser', stand = 'SS stand', foot = 'Foot massage', pump = 'Whirlpool pump', elcb = 'Earth leakage protection',
    led = 'Underwater LED light', air = 'Air bubble massage brass jets with blower', mood = 'Mood light', fallS = 'Small waterfall sheet',
    fallB = 'Big waterfall sheet', heat = 'Online heater', airLed = 'Air bubble bath LED light', heatT = 'Online heater with temperature controller',
    touch = 'Feather touch FM control panel';
  var base = [panel, whirl, over, head], star = [stand, foot, pump, elcb];
  var j = [stand, foot, pump, elcb, mood, fallS], jx = base.concat([pneu, spine, fallS, fallB, stand, foot, pump, elcb, mood]);
  window.PACKAGES = {
    'j-series': [
      ['J1 Basic', base.concat([pneu, spine], j)],
      ['J2 Silver', base.concat([pneu, spine, faucet, led], j)],
      ['J3 Gold', base.concat([spine, faucet, led, air], j)],
      ['J4 Platinum', base.concat([spine, faucet, fm, ozone, led, air], j)],
      ['J5 Diamond', base.concat([spine, faucet, fm, ozone, led, air, heat], j)]],
    'jx-series': [
      ['JX1 Basic', jx],
      ['JX2 Silver', jx.concat([faucet])],
      ['JX3 Gold', jx.concat([faucet, ozone, air, airLed])],
      ['JX4 Platinum', jx.concat([faucet, ozone, air, airLed, heatT])],
      ['JX5 Diamond', base.concat([touch, spine, fallS, fallB, ozone, heatT, stand, foot, pump, elcb, mood, faucet, air, airLed])]],
    'star-series': [
      ['Star 1', base.concat([pneu, spine], star)],
      ['Star 2', base.concat([pneu, spine, faucet], star, [led])],
      ['Star 3', base.concat([spine, faucet], star, [led, air])],
      ['Star 4', base.concat([spine, faucet, fm, ozone], star, [led, air])],
      ['Star 5', base.concat([spine, faucet, fm, ozone], star, [led, air, heat])]]
  };
})();

/* Colour choices shown on product pages. Confirm these match what the factory supplies. */
window.COLORS = {
  categories: { bathtubs: ['White', 'Ivory'], spas: ['White', 'Ivory'] },
  products: { vella: ['White', 'Matt Black'] },
  swatch: { 'White': '#ffffff', 'Ivory': '#fff4d8', 'Matt Black': '#222222' }
};
