<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
/**
 *
 * Countdown Widget .
 *
 */
class Kars_Loan_Calculator extends Widget_Base {

	public function get_name() {
		return 'karscalculator';
	}
	public function get_title() {
		return __( 'Loan Calculator', 'kars' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'kars' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'counter_section',
			[
				'label' 	=> __( 'Loan Calculator', 'kars' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		kars_select_field( $this, 'layout_style', 'Layout Style', [ 'Style One','Style Two'] ); 

		kars_general_fields( $this, 'title', 'Title', 'TEXTAREA2', 'Car Loan Calculator' );
		kars_general_fields( $this, 'subtitle', 'Subtitle', 'TEXTAREA2', 'Estimate your monthly auto loan payments with this calculator.' );
		kars_general_fields( $this, 'p_label', 'Price Label', 'TEXTAREA2', 'Price of vehicles' );
		kars_general_fields( $this, 'i_label', 'Interest Label', 'TEXTAREA2', 'Interest Rate' );
		kars_general_fields( $this, 't_label', 'Terms Label', 'TEXTAREA2', 'Terms' );
		kars_general_fields( $this, 'd_label', 'Down Label', 'TEXTAREA2', 'Down payment' );
		kars_general_fields( $this, 'dp_label', 'Down payment Label', 'TEXTAREA2', 'Down payment amountttt' );
		kars_general_fields( $this, 'am_label', 'Financed Label', 'TEXTAREA2', 'Amount financed' );
		kars_general_fields( $this, 'm_label', 'Monthly Label', 'TEXTAREA2', 'Monthly Payment' );
		kars_general_fields( $this, 'btn_label', 'Button Label', 'TEXTAREA2', 'Calculate' );



        $this->add_control(
			'date', [
				'label' 		=> __( 'Offer End Date With Time', 'kars' ),
				'type' 			=> Controls_Manager::DATE_TIME,
				'label_block' 	=> true,
			]
        );


		$this->end_controls_section();

         //---------------------------------------
			//Style Section Start
		//---------------------------------------

		kars_common_style_fields( $this, '02', 'Title', '{{WRAPPER}} .sec-title', ['1', '3'] );



	}

	protected function render() {

	$settings = $this->get_settings_for_display();

        $style =  $settings['layout_style'] == '1' ? 'contact-form-v1-wrap mb-4' : 'contact-form-v1-wrap style-3 me-xl-4';
        $btn =  $settings['layout_style'] == '1' ? 'th-btn bg-black w-100' : 'th-btn bg-black w-100 pill';
	    ?>
	    <div class="<?php echo esc_attr( $style ); ?>">
            <div class="title-area mb-35">
                <h4 class="sec-title mb-0"><?php echo esc_html($settings['title']); ?></h4>
                <p class="box-text"><?php echo esc_html($settings['subtitle']); ?></p>
            </div>
            <form class="quote-form">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="Priceofvehicles"><?php echo esc_html($settings['p_label']); ?></label>
                        <input type="number" class="form-control" id="vehicle-price" value="20000" />
                    </div>
                    <div class="form-group col-md-6">
                        <label for="Interest_Rate"><?php echo esc_html($settings['i_label']); ?></label>
                        <input type="number" class="form-control" id="interest-rate" value="12.5" readonly />
                    </div>
                    <div class="form-group col-md-6">
                        <label for="Terms"><?php echo esc_html($settings['t_label']); ?></label>
                        <input type="number" class="form-control" name="rate" id="loan-term" placeholder="10%">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="Down_payment"><?php echo esc_html($settings['d_label']); ?></label>
                        <input type="number" class="form-control" name="rate" id="down-payment" placeholder="Down payment">
                    </div>

                    <div class="col-12">
                        <ul class="contact-form__bottom">
                            <li>
                                <p><?php echo esc_html($settings['dp_label']); ?></p>
                                <p><span id="down-payment-amount">$0</span></p>
                            </li>
                            <li>
                                <p><?php echo esc_html($settings['am_label']); ?></p>
                                <p><span id="amount-financed">$0</span></p>
                            </li>
                            <li>
                                <p><?php echo esc_html($settings['m_label']); ?></p>
                                <p><span id="monthly-payment">$0</span></p>
                            </li>
                        </ul>
                    </div>
                    <div class="form-btn col-12">
                        <button type="button" class="<?php echo esc_attr( $btn ); ?>" onclick="calculateLoan()"><?php echo esc_html($settings['btn_label']); ?> <i class="fas fa-arrow-up-right"></i></button>
                    </div>
                </div>
                
            </form>
        </div>

	    <script>
	        function calculateLoan() {
	            let vehiclePrice = parseFloat(document.getElementById('vehicle-price').value);
	            let interestRate = 12.5 / 100 / 12;2;
	            let loanTerm = parseFloat(document.getElementById('loan-term').value);
	            let downPayment = parseFloat(document.getElementById('down-payment').value);

	            let loanAmount = vehiclePrice - downPayment;
	            let monthlyPayment = (loanAmount * interestRate) / (1 - Math.pow(1 + interestRate, -loanTerm));

	            document.getElementById('down-payment-amount').textContent = `$${downPayment.toFixed(2)}`;
	            document.getElementById('amount-financed').textContent = `$${loanAmount.toFixed(2)}`;
	            document.getElementById('monthly-payment').textContent = `$${monthlyPayment.toFixed(2)}`;
	        }
	    </script>

	    <?php
	}
}